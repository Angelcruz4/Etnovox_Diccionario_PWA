(() => {
    const DATABASE_NAME = 'etnovox-offline';
    const DATABASE_VERSION = 2;
    const DICTIONARY_STORE = 'dictionary';
    const SUGGESTIONS_STORE = 'suggestions';
    const SETTINGS_STORE = 'settings';
    const SNAPSHOT_KEY = 'latest';
    const SYNC_TAG = 'etnovox-suggestions-sync';
    let flushingQueue = false;

    function openDatabase() {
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
                if (!database.objectStoreNames.contains(SETTINGS_STORE)) {
                    database.createObjectStore(SETTINGS_STORE, { keyPath: 'key' });
                }
            };
            request.onsuccess = () => {
                request.result.onversionchange = () => request.result.close();
                resolve(request.result);
            };
            request.onerror = () => reject(request.error);
        });
    }

    async function databaseOperation(storeNames, mode, operation) {
        const database = await openDatabase();

        try {
            return await new Promise((resolve, reject) => {
                const transaction = database.transaction(storeNames, mode);
                const result = operation(transaction);

                transaction.oncomplete = () => resolve(result);
                transaction.onerror = () => reject(transaction.error);
                transaction.onabort = () => reject(transaction.error);
            });
        } finally {
            database.close();
        }
    }

    function getFromStore(storeName, key) {
        return openDatabase().then((database) => new Promise((resolve, reject) => {
            const request = database.transaction(storeName, 'readonly').objectStore(storeName).get(key);
            request.onsuccess = () => {
                database.close();
                resolve(request.result);
            };
            request.onerror = () => {
                database.close();
                reject(request.error);
            };
        }));
    }

    async function saveDictionary(entries) {
        await databaseOperation(DICTIONARY_STORE, 'readwrite', (transaction) => {
            transaction.objectStore(DICTIONARY_STORE).put(entries, SNAPSHOT_KEY);
        });
    }

    async function saveCsrfToken(token) {
        if (!token) {
            return;
        }

        await databaseOperation(SETTINGS_STORE, 'readwrite', (transaction) => {
            transaction.objectStore(SETTINGS_STORE).put({ key: 'csrfToken', value: token });
        });
    }

    async function getCsrfToken() {
        const metaToken = document.querySelector('meta[name="csrf-token"]')?.content;
        if (metaToken) {
            await saveCsrfToken(metaToken);
            return metaToken;
        }

        return (await getFromStore(SETTINGS_STORE, 'csrfToken'))?.value || '';
    }

    function normalize(value) {
        return value
            .toLocaleLowerCase('es')
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '');
    }

    function normalizeStoredEntry(entry) {
        const espanol = entry.espanol || entry.spanish || '';
        const tseltal = entry.tseltal || '';

        return {
            espanol,
            tseltal,
            search: normalize(`${espanol} ${tseltal}`)
        };
    }

    async function cacheRenderedDictionary() {
        const grid = document.getElementById('dictionaryGrid');
        if (!grid) {
            return;
        }

        const entries = [...grid.querySelectorAll('[data-dictionary-row]')].map((row) => {
            const words = row.querySelectorAll('.dict-word-text');
            const espanol = words[0]?.textContent.trim() || '';
            const tseltal = words[1]?.textContent.trim() || '';

            return { espanol, tseltal, search: normalize(`${espanol} ${tseltal}`) };
        }).filter((entry) => entry.espanol && entry.tseltal);

        await saveDictionary(entries);
    }

    async function addEntryToSnapshot(entry) {
        if (!entry?.tseltal || !entry?.espanol) {
            return;
        }

        const currentEntries = (await getFromStore(DICTIONARY_STORE, SNAPSHOT_KEY) || [])
            .map(normalizeStoredEntry);
        const existingIndex = currentEntries.findIndex((item) => normalize(item.tseltal) === normalize(entry.tseltal));
        const newEntry = {
            espanol: entry.espanol,
            tseltal: entry.tseltal,
            search: normalize(`${entry.espanol} ${entry.tseltal}`)
        };

        if (existingIndex === -1) {
            currentEntries.push(newEntry);
        } else {
            currentEntries[existingIndex] = newEntry;
        }

        await saveDictionary(currentEntries);
    }

    function addEntryToRenderedDictionary(entry) {
        const grid = document.getElementById('dictionaryGrid');
        if (!grid || !entry?.tseltal || !entry?.espanol) {
            return;
        }

        const existing = [...grid.querySelectorAll('[data-dictionary-row]')].find((row) => {
            const tzeltal = row.querySelectorAll('.dict-word-text')[1]?.textContent.trim();
            return normalize(tzeltal || '') === normalize(entry.tseltal);
        });

        if (existing) {
            return;
        }

        const card = document.createElement('div');
        const words = document.createElement('div');
        const spanishBlock = document.createElement('div');
        const spanishLabel = document.createElement('span');
        const spanishWord = document.createElement('span');
        const arrow = document.createElement('i');
        const tzeltalBlock = document.createElement('div');
        const tzeltalLabel = document.createElement('span');
        const tzeltalWord = document.createElement('span');

        card.className = 'dict-card';
        card.dataset.dictionaryRow = '';
        card.dataset.search = normalize(`${entry.tseltal} ${entry.espanol}`);
        words.className = 'dict-card-words';
        spanishBlock.className = 'dict-word-block';
        spanishLabel.className = 'dict-word-lang';
        spanishLabel.textContent = 'Español';
        spanishWord.className = 'dict-word-text';
        spanishWord.textContent = entry.espanol;
        arrow.className = 'bi bi-arrow-left-right dict-card-arrow';
        tzeltalBlock.className = 'dict-word-block';
        tzeltalLabel.className = 'dict-word-lang';
        tzeltalLabel.textContent = 'Tzeltal';
        tzeltalWord.className = 'dict-word-text dict-word-highlight';
        tzeltalWord.textContent = entry.tseltal;

        spanishBlock.append(spanishLabel, spanishWord);
        tzeltalBlock.append(tzeltalLabel, tzeltalWord);
        words.append(spanishBlock, arrow, tzeltalBlock);
        card.append(words);
        grid.append(card);

        const searchInput = document.getElementById('dictionarySearch');
        searchInput?.dispatchEvent(new Event('input'));
    }

    async function readDictionary() {
        return (await getFromStore(DICTIONARY_STORE, SNAPSHOT_KEY) || [])
            .map(normalizeStoredEntry);
    }

    async function getQueuedSuggestions() {
        const database = await openDatabase();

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

    async function saveQueuedSuggestion(suggestion) {
        await databaseOperation(SUGGESTIONS_STORE, 'readwrite', (transaction) => {
            transaction.objectStore(SUGGESTIONS_STORE).put(suggestion);
        });
    }

    async function removeQueuedSuggestion(id) {
        await databaseOperation(SUGGESTIONS_STORE, 'readwrite', (transaction) => {
            transaction.objectStore(SUGGESTIONS_STORE).delete(id);
        });
    }

    async function renderQueue() {
        const queue = document.getElementById('suggestionQueue');
        const list = document.getElementById('suggestionQueueList');

        if (!queue || !list) {
            return;
        }

        const suggestions = await getQueuedSuggestions();
        list.replaceChildren();
        queue.hidden = suggestions.length === 0;

        suggestions.forEach((suggestion) => {
            const item = document.createElement('li');
            const description = document.createElement('span');
            description.textContent = `${suggestion.tseltal} — ${suggestion.espanol}`;
            item.append(description);

            if (suggestion.lastError) {
                const error = document.createElement('p');
                error.textContent = suggestion.lastError;
                item.append(error);
            } else {
                const pending = document.createElement('p');
                pending.textContent = 'Pendiente de enviar cuando haya conexión.';
                item.append(pending);
            }

            const removeButton = document.createElement('button');
            removeButton.type = 'button';
            removeButton.className = 'suggestion-remove';
            removeButton.textContent = 'Quitar';
            removeButton.addEventListener('click', async () => {
                await removeQueuedSuggestion(suggestion.id);
                await renderQueue();
            });
            item.append(removeButton);
            list.append(item);
        });
    }

    async function registerBackgroundSync() {
        if (!('serviceWorker' in navigator)) {
            return;
        }

        try {
            const registration = await navigator.serviceWorker.ready;
            if ('sync' in registration) {
                await registration.sync.register(SYNC_TAG);
            }
        } catch (error) {
            console.error('No se pudo programar el envío en segundo plano:', error);
        }
    }

    async function sendSuggestion(suggestion, csrfToken) {
        const form = document.getElementById('dictionarySuggestionForm');
        const endpoint = form?.dataset.endpoint || '/dictionary/suggestions';
        const response = await fetch(endpoint, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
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
                throw new Error('El servidor respondió en un formato inesperado. La sugerencia quedó pendiente para reintentar sin duplicarla.');
            }
            console.error('El servidor devolvió una respuesta de error que no es JSON:', parseError);
        }

        if (response.ok) {
            if (!payload?.entry?.tseltal || !payload?.entry?.espanol) {
                throw new Error('No se pudo verificar la respuesta del servidor. La sugerencia quedó pendiente para reintentar.');
            }
            await addEntryToSnapshot(payload.entry);
            await removeQueuedSuggestion(suggestion.id);
            return payload;
        }

        const validationMessage = payload?.errors
            ? Object.values(payload.errors).flat().join(' ')
            : '';
        const responseMessage = response.status === 401
            ? 'La sesión ya no está activa. Inicia sesión con conexión para enviar la sugerencia.'
            : response.status === 419
                ? 'La sesión expiró. Abre de nuevo el diccionario con conexión para reintentar el envío.'
                : payload?.message;
        const error = new Error(validationMessage || responseMessage || 'No se pudo enviar la sugerencia.');
        error.status = response.status;
        throw error;
    }

    async function flushQueue() {
        if (flushingQueue || !navigator.onLine) {
            return;
        }

        flushingQueue = true;
        try {
            const csrfToken = await getCsrfToken();
            if (!csrfToken) {
                return;
            }

            const suggestions = await getQueuedSuggestions();
            for (const suggestion of suggestions) {
                try {
                    suggestion.csrfToken = csrfToken;
                    await saveQueuedSuggestion(suggestion);
                    const result = await sendSuggestion(suggestion, csrfToken);
                    addEntryToRenderedDictionary(result.entry);
                    const status = document.getElementById('suggestionStatus');
                    if (status) {
                        status.textContent = result.message;
                    }
                } catch (error) {
                    suggestion.lastError = error.message;
                    await saveQueuedSuggestion(suggestion);

                    if (error.status === 401 || error.status === 419) {
                        break;
                    }
                    if (error.status === 409 || error.status === 422) {
                        continue;
                    }
                    break;
                }
            }
        } catch (error) {
            console.error('No se pudieron sincronizar las sugerencias pendientes:', error);
        } finally {
            flushingQueue = false;
            await renderQueue();
        }
    }

    function createId() {
        if (crypto.randomUUID) {
            return crypto.randomUUID();
        }

        return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, (character) => {
            const random = Math.random() * 16 | 0;
            const value = character === 'x' ? random : (random & 0x3 | 0x8);
            return value.toString(16);
        });
    }

    function setupSuggestionForm() {
        const form = document.getElementById('dictionarySuggestionForm');
        const status = document.getElementById('suggestionStatus');
        const submitButton = document.getElementById('suggestionSubmit');

        if (!form || !status || !submitButton) {
            return;
        }

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const tseltal = form.elements.tseltal.value.trim();
            const espanol = form.elements.espanol.value.trim();

            if (!tseltal || !espanol) {
                status.textContent = 'Completa ambos campos antes de enviar.';
                return;
            }

            submitButton.disabled = true;
            status.textContent = 'Guardando la sugerencia…';

            try {
                const suggestion = {
                    id: createId(),
                    tseltal,
                    espanol,
                    csrfToken: await getCsrfToken(),
                    createdAt: new Date().toISOString(),
                    lastError: ''
                };

                await saveQueuedSuggestion(suggestion);
                await renderQueue();

                if (!navigator.onLine) {
                    status.textContent = 'Se guardó en este dispositivo y se enviará cuando vuelva la conexión.';
                    form.reset();
                    await registerBackgroundSync();
                    return;
                }

                try {
                    const result = await sendSuggestion(suggestion, suggestion.csrfToken);
                    addEntryToRenderedDictionary(result.entry);
                    status.textContent = result.message;
                    form.reset();
                } catch (error) {
                    suggestion.lastError = error.message;
                    await saveQueuedSuggestion(suggestion);

                    if (!error.status || error.status >= 500 || error.status === 429) {
                        status.textContent = 'No se pudo confirmar el envío. La sugerencia quedó guardada y se reintentará automáticamente.';
                        await registerBackgroundSync();
                    } else {
                        status.textContent = error.message;
                    }
                }
            } catch (error) {
                console.error('No se pudo guardar la sugerencia en este dispositivo:', error);
                status.textContent = 'No se pudo guardar la sugerencia localmente. Revisa el almacenamiento del navegador e inténtalo de nuevo.';
            } finally {
                submitButton.disabled = false;
                await renderQueue();
            }
        });
    }

    function renderOfflineDictionary(entries) {
        const input = document.getElementById('offlineSearch');
        const status = document.getElementById('offlineStatus');
        const results = document.getElementById('dictionaryResults');
        const emptyState = document.getElementById('offlineEmpty');
        const retryButton = document.getElementById('retryConnection');

        if (!input || !status || !results) {
            return;
        }

        if (entries.length === 0) {
            status.textContent = 'Aún no hay palabras guardadas. Conéctate y abre el diccionario para prepararlo sin conexión.';
            input.disabled = true;
        } else {
            status.textContent = `${entries.length} palabras guardadas. Puede que no incluyan cambios recientes.`;
        }

        function updateResults() {
            const term = normalize(input.value.trim());
            const matchingEntries = entries.filter((entry) => entry.search.includes(term));
            results.replaceChildren();

            matchingEntries.slice(0, 300).forEach((entry) => {
                const card = document.createElement('article');
                const spanish = document.createElement('p');
                const tzeltal = document.createElement('p');
                const spanishValue = document.createElement('span');
                const tzeltalValue = document.createElement('span');
                const spanishLabel = document.createElement('strong');
                const tzeltalLabel = document.createElement('strong');

                card.className = 'offline-entry';
                spanishLabel.className = 'offline-word-label';
                tzeltalLabel.className = 'offline-word-label';
                spanishValue.className = 'offline-word';
                tzeltalValue.className = 'offline-word offline-word-tzeltal';
                spanishLabel.textContent = 'Español: ';
                tzeltalLabel.textContent = 'Tzeltal: ';
                spanishValue.textContent = entry.espanol;
                tzeltalValue.textContent = entry.tseltal;
                spanish.append(spanishLabel, spanishValue);
                tzeltal.append(tzeltalLabel, tzeltalValue);
                card.append(spanish, tzeltal);
                results.append(card);
            });

            if (emptyState) {
                emptyState.hidden = matchingEntries.length > 0;
            }

            if (entries.length > 0) {
                status.textContent = matchingEntries.length === 0
                    ? 'No encontramos palabras que coincidan con la búsqueda.'
                    : `${matchingEntries.length} palabras encontradas${matchingEntries.length > 300 ? ' (se muestran las primeras 300)' : ''}. Puede que no incluyan cambios recientes.`;
            }
        }

        input.addEventListener('input', updateResults);
        retryButton?.addEventListener('click', () => window.location.reload());
        updateResults();
    }

    document.addEventListener('DOMContentLoaded', async () => {
        try {
            await cacheRenderedDictionary();
            await getCsrfToken();
            setupSuggestionForm();
            await renderQueue();
            await flushQueue();

            if (document.getElementById('offlineDictionary')) {
                renderOfflineDictionary(await readDictionary());
            }
        } catch (error) {
            console.error('No se pudo preparar el diccionario o las sugerencias offline:', error);

            const status = document.getElementById('offlineStatus') || document.getElementById('suggestionStatus');
            if (status) {
                status.textContent = 'No se pudo acceder al almacenamiento local de este dispositivo.';
            }
        }
    });

    window.addEventListener('etnovox:connection-restored', (event) => {
        event.detail?.waitUntil(flushQueue());
    });

    navigator.serviceWorker?.addEventListener('message', async (event) => {
        if (event.data?.type === 'etnovox-suggestion-synced') {
            try {
                if (event.data.entry) {
                    await addEntryToSnapshot(event.data.entry);
                    addEntryToRenderedDictionary(event.data.entry);
                }
                await renderQueue();

                const status = document.getElementById('suggestionStatus');
                if (status) {
                    status.textContent = event.data.message;
                }
            } catch (error) {
                console.error('No se pudo actualizar el estado de sincronización:', error);
            }
        }
    });
})();
