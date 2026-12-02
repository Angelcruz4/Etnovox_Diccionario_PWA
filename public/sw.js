const CACHE_NAME = 'etnovox-static-v4';
const OFFLINE_URL = '/offline.html';
const DATABASE_NAME = 'etnovox-offline';
const DATABASE_VERSION = 2;
const SUGGESTIONS_STORE = 'suggestions';
const DICTIONARY_STORE = 'dictionary';
const SNAPSHOT_KEY = 'latest';
const SUGGESTION_SYNC_TAG = 'etnovox-suggestions-sync';
const OFFLINE_ASSETS = [
    OFFLINE_URL,
    '/js/offline-dictionary.js',
    '/js/register-sw.js',
    '/css/style.css',
    '/css/offline-dictionary.css',
    '/img/Icono_Aplicacion.png'
];
const STATIC_PATHS = [
    /^\/css\//,
    /^\/js\//,
    /^\/img\//,
    /^\/build\//,
    /^\/manifest\.json$/,
    /^\/favicon\.ico$/
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then((cache) => cache.addAll(OFFLINE_ASSETS))
            .then(() => self.skipWaiting())
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys()
            .then((cacheNames) => Promise.all(
                cacheNames
                    .filter((name) => name.startsWith('etnovox-static-') && name !== CACHE_NAME)
                    .map((name) => caches.delete(name))
            ))
            .then(() => self.clients.claim())
    );
});

self.addEventListener('sync', (event) => {
    if (event.tag === SUGGESTION_SYNC_TAG) {
        event.waitUntil(syncQueuedSuggestions());
    }
});

self.addEventListener('fetch', (event) => {
    const request = event.request;
    const url = new URL(request.url);

    if (request.method !== 'GET' || url.origin !== self.location.origin) {
        return;
    }

    if (request.mode === 'navigate') {
        event.respondWith(
            fetch(request).catch(async () => {
                const offlinePage = await caches.match(OFFLINE_URL);

                return offlinePage || new Response('EtnoVox no está disponible sin conexión.', {
                    status: 503,
                    headers: { 'Content-Type': 'text/plain; charset=utf-8' }
                });
            })
        );
        return;
    }

    if (!STATIC_PATHS.some((path) => path.test(url.pathname))) {
        return;
    }

    event.respondWith((async () => {
        let response;

        try {
            response = await fetch(request);
        } catch (networkError) {
            const cachedResponse = await caches.match(request);

            if (cachedResponse) {
                return cachedResponse;
            }

            throw networkError;
        }

        if (response.ok && response.type === 'basic') {
            try {
                const cache = await caches.open(CACHE_NAME);
                await cache.put(request, response.clone());
            } catch (cacheError) {
                console.error('No se pudo actualizar el caché de EtnoVox:', cacheError);
            }
        }

        return response;
    })());
});

function openOfflineDatabase() {
    return new Promise((resolve, reject) => {
        const request = indexedDB.open(DATABASE_NAME, DATABASE_VERSION);

        request.onupgradeneeded = () => {
            const database = request.result;

            if (!database.objectStoreNames.contains(DICTIONARY_STORE)) {
                database.createObjectStore(DICTIONARY_STORE);
            }
            if (!database.objectStoreNames.contains(SUGGESTIONS_STORE)) {
                database.createObjectStore(SUGGESTIONS_STORE, { keyPath: 'id' });
            }
            if (!database.objectStoreNames.contains('settings')) {
                database.createObjectStore('settings', { keyPath: 'key' });
            }
        };
        request.onsuccess = () => {
            request.result.onversionchange = () => request.result.close();
            resolve(request.result);
        };
        request.onerror = () => reject(request.error);
    });
}

function normalizeDictionaryText(value) {
    return value
        .toLocaleLowerCase('es')
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '');
}

async function getQueuedSuggestions() {
    const database = await openOfflineDatabase();

    try {
        return await new Promise((resolve, reject) => {
            const request = database.transaction(SUGGESTIONS_STORE, 'readonly')
                .objectStore(SUGGESTIONS_STORE)
                .getAll();
            request.onsuccess = () => resolve(request.result || []);
            request.onerror = () => reject(request.error);
        });
    } finally {
        database.close();
    }
}

async function updateQueuedSuggestion(suggestion) {
    const database = await openOfflineDatabase();

    try {
        await new Promise((resolve, reject) => {
            const transaction = database.transaction(SUGGESTIONS_STORE, 'readwrite');
            transaction.objectStore(SUGGESTIONS_STORE).put(suggestion);
            transaction.oncomplete = resolve;
            transaction.onerror = () => reject(transaction.error);
            transaction.onabort = () => reject(transaction.error);
        });
    } finally {
        database.close();
    }
}

async function completeQueuedSuggestion(id, entry) {
    const database = await openOfflineDatabase();

    try {
        await new Promise((resolve, reject) => {
            const transaction = database.transaction([SUGGESTIONS_STORE, DICTIONARY_STORE], 'readwrite');
            const suggestions = transaction.objectStore(SUGGESTIONS_STORE);
            const dictionary = transaction.objectStore(DICTIONARY_STORE);
            suggestions.delete(id);

            if (entry?.tseltal && entry?.espanol) {
                const request = dictionary.get(SNAPSHOT_KEY);
                request.onsuccess = () => {
                    const entries = (request.result || []).map((item) => {
                        const espanol = item.espanol || item.spanish || '';
                        const tseltal = item.tseltal || '';

                        return {
                            espanol,
                            tseltal,
                            search: normalizeDictionaryText(`${espanol} ${tseltal}`)
                        };
                    });
                    const normalized = normalizeDictionaryText(entry.tseltal);
                    const index = entries.findIndex((item) => normalizeDictionaryText(item.tseltal) === normalized);
                    const newEntry = {
                        tseltal: entry.tseltal,
                        espanol: entry.espanol,
                        search: normalizeDictionaryText(`${entry.tseltal} ${entry.espanol}`)
                    };

                    if (index === -1) {
                        entries.push(newEntry);
                    } else {
                        entries[index] = newEntry;
                    }

                    dictionary.put(entries, SNAPSHOT_KEY);
                };
                request.onerror = () => reject(request.error);
            }

            transaction.oncomplete = resolve;
            transaction.onerror = () => reject(transaction.error);
            transaction.onabort = () => reject(transaction.error);
        });
    } finally {
        database.close();
    }
}

async function notifyClients(message) {
    const windows = await self.clients.matchAll({ type: 'window', includeUncontrolled: true });
    windows.forEach((client) => client.postMessage(message));
}

async function syncQueuedSuggestions() {
    const suggestions = await getQueuedSuggestions();

    for (const suggestion of suggestions) {
        if (!suggestion.csrfToken) {
            suggestion.lastError = 'Inicia sesión con conexión para autorizar el envío de esta sugerencia.';
            await updateQueuedSuggestion(suggestion);
            continue;
        }

        const response = await fetch('/dictionary/suggestions', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': suggestion.csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                id: suggestion.id,
                tseltal: suggestion.tseltal,
                espanol: suggestion.espanol
            })
        });

        let payload = {};
        try {
            payload = await response.json();
        } catch (parseError) {
            if (response.ok) {
                throw new Error('El servidor respondió en un formato inesperado; la sugerencia se reintentará.');
            }
            console.error('El servidor devolvió una respuesta de error que no es JSON:', parseError);
        }

        if (response.ok) {
            if (!payload?.entry?.tseltal || !payload?.entry?.espanol) {
                throw new Error('No se pudo verificar la respuesta del servidor; la sugerencia se reintentará.');
            }
            await completeQueuedSuggestion(suggestion.id, payload.entry);
            await notifyClients({
                type: 'etnovox-suggestion-synced',
                id: suggestion.id,
                entry: payload.entry,
                message: payload.message || 'La sugerencia se sincronizó correctamente.'
            });
            continue;
        }

        const message = response.status === 401
            ? 'La sesión ya no está activa. Inicia sesión con conexión para enviar la sugerencia.'
            : response.status === 419
                ? 'La sesión expiró. Abre de nuevo el diccionario con conexión para reintentar el envío.'
                : payload?.message || 'No se pudo enviar la sugerencia.';
        suggestion.lastError = message;
        await updateQueuedSuggestion(suggestion);
        await notifyClients({
            type: 'etnovox-suggestion-synced',
            id: suggestion.id,
            message
        });

        if (response.status === 401 || response.status === 419 || response.status === 409 || response.status === 422) {
            continue;
        }

        throw new Error(message);
    }
}
