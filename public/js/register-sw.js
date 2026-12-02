if ('serviceWorker' in navigator) {
  window.addEventListener('load', () => {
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