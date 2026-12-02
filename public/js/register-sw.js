(() => {
  const NOTICE_ID = 'etnovox-connection-notice';
  const NOTICE_DURATION = 5000;
  let reconnecting = false;
  let reloadScheduled = false;
  let noticeTimer;

  function getNotice() {
    let notice = document.getElementById(NOTICE_ID)
      || document.querySelector('.offline-connection-notice');
    if (!notice) {
      notice = document.createElement('div');
      notice.setAttribute('role', 'status');
      notice.setAttribute('aria-live', 'assertive');
      document.body.append(notice);
    }

    notice.id = NOTICE_ID;
    Object.assign(notice.style, {
      position: 'fixed',
      top: '12px',
      left: '50%',
      margin: '0',
      zIndex: '2147483647',
      width: 'max-content',
      maxWidth: 'calc(100% - 32px)',
      padding: '12px 18px',
      border: '1px solid #6b6b6b',
      borderRadius: '12px',
      background: '#1a1a1a',
      color: '#f2f2f2',
      boxShadow: '0 8px 28px rgba(0, 0, 0, .35)',
      font: '600 14px/1.5 system-ui, sans-serif',
      textAlign: 'center',
      transform: 'translateX(-50%)'
    });
    return notice;
  }

  function showNotice(message) {
    const notice = getNotice();
    notice.textContent = message;
    notice.hidden = false;
    window.clearTimeout(noticeTimer);
    noticeTimer = window.setTimeout(() => {
      notice.hidden = true;
    }, NOTICE_DURATION);
  }

  function delay(milliseconds) {
    return new Promise((resolve) => window.setTimeout(resolve, milliseconds));
  }

  async function checkServerConnection() {
    try {
      const response = await fetch(`/login?connection_check=${Date.now()}`, {
        cache: 'no-store',
        credentials: 'same-origin',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      });

      return response.status < 500;
    } catch (error) {
      return false;
    }
  }

  function waitForConnectionHandlers() {
    const pendingTasks = [];
    const event = new CustomEvent('etnovox:connection-restored', {
      detail: {
        waitUntil(task) {
          pendingTasks.push(Promise.resolve(task));
        }
      }
    });

    window.dispatchEvent(event);
    return Promise.allSettled(pendingTasks);
  }

  async function recoverConnection() {
    if (reconnecting || reloadScheduled) {
      return;
    }

    reconnecting = true;
    showNotice('Conexión detectada. Comprobando el servidor y sincronizando sugerencias…');

    try {
      let connected = false;
      for (let attempt = 0; attempt < 6; attempt += 1) {
        connected = await checkServerConnection();
        if (connected) {
          break;
        }

        await delay(1500);
      }

      if (!connected) {
        showNotice('La red volvió, pero EtnoVox aún no responde. Se volverá a comprobar automáticamente.');
        window.setTimeout(recoverConnection, 5000);
        return;
      }

      await waitForConnectionHandlers();
      showNotice('Conexión restablecida. Actualizando EtnoVox…');
      reloadScheduled = true;

      window.setTimeout(() => {
        if (window.location.pathname === '/offline.html') {
          window.location.replace('/dashboard');
        } else {
          window.location.reload();
        }
      }, 1200);
    } finally {
      reconnecting = false;
    }
  }

  window.addEventListener('offline', () => {
    reloadScheduled = false;
    showNotice('No tienes conexión a internet. Puedes seguir usando el diccionario guardado en este dispositivo.');
  });

  window.addEventListener('online', recoverConnection);

  const offlinePageNotice = document.querySelector('.offline-connection-notice');
  if (offlinePageNotice) {
    showNotice(offlinePageNotice.textContent.trim());
  } else if (!navigator.onLine) {
    document.addEventListener('DOMContentLoaded', () => {
      showNotice('No tienes conexión a internet. Puedes seguir usando el diccionario guardado en este dispositivo.');
    }, { once: true });
  }

  if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
      if (!navigator.onLine) {
        return;
      }

      navigator.serviceWorker
        .register('/sw.js')
        .then((registration) => registration.update().catch((error) => {
          console.error('No se pudo comprobar si hay una actualización del service worker:', error);
        }))
        .catch((error) => {
          console.error('No se pudo registrar el service worker de EtnoVox:', error);
        });
    });
  }
})();