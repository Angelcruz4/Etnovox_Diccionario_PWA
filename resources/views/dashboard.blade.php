@extends('layouts.base')
@section('title', 'EtnoVox - Diccionario Tzeltal')

@section('contenido')

{{-- ============================================
HERO DEL DICCIONARIO
============================================ --}}

<section class="dict-hero-modern">
    <div class="dict-hero-bg">
        <div class="dict-hero-gradient"></div>
        <div class="dict-glow-orb orb-1"></div>
        <div class="dict-glow-orb orb-2"></div>
    </div>

    <div class="dict-hero-content">
        <div class="dict-hero-badge animate-on-scroll">
            <i class="bi bi-book"></i>
            <span>Diccionario bilingüe</span>
        </div>

        <h1 class="dict-hero-title animate-on-scroll" style="animation-delay: 0.1s;">
            Diccionario <br>
            <span class="dict-highlight">Tzeltal - Español</span>
        </h1>

        <p class="dict-hero-desc animate-on-scroll" style="animation-delay: 0.2s;">
            Busca una palabra en cualquiera de los dos idiomas y encuentra su significado al instante.
        </p>

        <div class="dict-search-form animate-on-scroll" style="animation-delay: 0.3s;">
            <i class="bi bi-search dict-search-icon"></i>
            <input type="search" id="dictionarySearch" class="dict-search-input" autocomplete="off"
                placeholder="Buscar palabra en español o tzeltal...">
            <button type="button" id="dictionaryClear" class="dict-search-clear" title="Limpiar búsqueda" hidden>
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="dict-hero-stats animate-on-scroll" style="animation-delay: 0.4s;">
            <div class="dict-stat">
                <span class="dict-stat-number" id="dictionaryVisibleCount">{{ $diccionario->count() }}</span>
                <span class="dict-stat-label">Palabras disponibles</span>
            </div>
        </div>
    </div>
</section>

{{-- ============================================
LISTADO DE PALABRAS
============================================ --}}
<section class="dict-list-section">
    <div class="dict-container">
        <div class="dict-grid" id="dictionaryGrid">
            @foreach ($diccionario as $index => $entry)
                <div class="dict-card animate-on-scroll" data-dictionary-row
                    data-search="{{ \Illuminate\Support\Str::lower($entry->tseltal.' '.$entry->espanol) }}"
                    style="animation-delay: {{ min($index * 0.04, 0.4) }}s;">
                    <div class="dict-card-words">
                        <div class="dict-word-block">
                            <span class="dict-word-lang">Español</span>
                            <span class="dict-word-text">{{ $entry->espanol }}</span>
                        </div>

                        <i class="bi bi-arrow-left-right dict-card-arrow"></i>

                        <div class="dict-word-block">
                            <span class="dict-word-lang">Tzeltal</span>
                            <span class="dict-word-text dict-word-highlight">{{ $entry->tseltal }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="dict-empty" id="dictionaryEmpty" hidden>
            <i class="bi bi-emoji-frown"></i>
            <p>No encontramos una palabra con esa búsqueda.</p>
        </div>
    </div>
</section>

<section class="dict-suggestion-section" aria-labelledby="dictionarySuggestionTitle">
    <div class="dict-suggestion-card">
        <h2 id="dictionarySuggestionTitle">¿Conoces otra sugerencia? Añádela</h2>
        <p>Comparte una palabra en tzeltal y su traducción al español. Si no tienes conexión, se guardará en este dispositivo para enviarse después.</p>

        <form id="dictionarySuggestionForm" data-endpoint="{{ route('dictionary.suggestions.store') }}">
            <label for="suggestionTseltal">Palabra en tzeltal</label>
            <input id="suggestionTseltal" name="tseltal" type="text" maxlength="150" required autocomplete="off">

            <label for="suggestionSpanish">Traducción al español</label>
            <input id="suggestionSpanish" name="espanol" type="text" maxlength="150" required autocomplete="off">

            <button type="submit" id="suggestionSubmit">Enviar sugerencia</button>
            <p id="suggestionStatus" role="status" aria-live="polite"></p>
        </form>

        <div id="suggestionQueue" class="dict-suggestion-queue" aria-live="polite" hidden>
            <h3>Sugerencias pendientes en este dispositivo</h3>
            <ul id="suggestionQueueList"></ul>
        </div>
    </div>
</section>

{{-- ============================================
ESTILOS EXCLUSIVOS
============================================ --}}
<style>
    .dict-suggestion-section {
        padding: 0 5% 64px;
        background: var(--bg-base);
    }

    .dict-suggestion-card {
        width: min(100%, 720px);
        margin: 0 auto;
        padding: 28px;
        border: 1px solid var(--border-color);
        border-radius: 18px;
        background: var(--bg-card);
        color: var(--text-main);
    }

    .dict-suggestion-card h2,
    .dict-suggestion-queue h3 {
        margin-top: 0;
        color: var(--text-main);
    }

    .dict-suggestion-card > p {
        color: var(--text-muted);
        line-height: 1.6;
    }

    #dictionarySuggestionForm {
        display: grid;
        gap: 10px;
        margin-top: 20px;
    }

    #dictionarySuggestionForm label {
        color: var(--text-main);
        font-weight: 600;
        text-align: left;
    }

    #dictionarySuggestionForm input {
        width: 100%;
        box-sizing: border-box;
        padding: 12px 14px;
        border: 1px solid var(--border-color);
        border-radius: 10px;
        background: var(--bg-base);
        color: var(--text-main);
        font: inherit;
    }

    #dictionarySuggestionForm button,
    .suggestion-remove {
        justify-self: start;
        padding: 11px 16px;
        border: 0;
        border-radius: 10px;
        background: var(--primary);
        color: #fff;
        font: inherit;
        font-weight: 700;
        cursor: pointer;
    }

    #dictionarySuggestionForm button:disabled {
        opacity: .6;
        cursor: wait;
    }

    #suggestionStatus {
        min-height: 1.5em;
        margin: 4px 0 0;
        color: var(--text-muted);
    }

    .dict-suggestion-queue {
        margin-top: 24px;
        padding-top: 18px;
        border-top: 1px solid var(--border-color);
    }

    #suggestionQueueList {
        display: grid;
        gap: 12px;
        padding-left: 20px;
        text-align: left;
    }

    #suggestionQueueList li {
        color: var(--text-muted);
    }

    .suggestion-remove {
        margin: 6px 0 0 8px;
        padding: 5px 9px;
        background: transparent;
        border: 1px solid var(--border-color);
        color: var(--text-main);
        font-size: .85rem;
    }

    /* ============================================
    HERO DEL DICCIONARIO
    ============================================ */
    .dict-hero-modern {
        position: relative;
        padding: 80px 5% 60px;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        overflow: hidden;
        background: var(--bg-base);
    }

    .dict-hero-bg {
        position: absolute;
        inset: 0;
        z-index: 0;
    }

    .dict-hero-gradient {
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse at 50% 0%, rgba(166, 166, 166, 0.08) 0%, transparent 60%);
    }

    .dict-glow-orb {
        position: absolute;
        border-radius: 50%;
        filter: blur(80px);
        opacity: 0.12;
        animation: pulseGlowDict 4s ease-in-out infinite;
    }

    .dict-glow-orb.orb-1 {
        width: 300px;
        height: 300px;
        background: var(--primary);
        top: -100px;
        left: 10%;
    }

    .dict-glow-orb.orb-2 {
        width: 260px;
        height: 260px;
        background: var(--primary);
        top: 40px;
        right: 10%;
        animation-delay: 1.5s;
    }

    @keyframes pulseGlowDict {

        0%,
        100% {
            transform: scale(1);
            opacity: 0.1;
        }

        50% {
            transform: scale(1.15);
            opacity: 0.18;
        }
    }

    .dict-hero-content {
        position: relative;
        z-index: 1;
        max-width: 720px;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .dict-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 18px;
        border-radius: 50px;
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.08);
        color: var(--text-muted);
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 24px;
    }

    .dict-hero-badge i {
        color: var(--primary);
    }

    .dict-hero-title {
        font-family: 'Montserrat', sans-serif;
        font-size: 48px;
        font-weight: 800;
        line-height: 1.15;
        color: var(--text-main);
        margin: 0 0 20px;
    }

    .dict-highlight {
        background: linear-gradient(135deg, var(--text-main), var(--primary));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .dict-hero-desc {
        font-size: 17px;
        color: var(--text-muted);
        line-height: 1.6;
        margin: 0 0 36px;
    }

    /* ============================================
    BUSCADOR
    ============================================ */
    .dict-search-form {
        position: relative;
        display: flex;
        align-items: center;
        width: 100%;
        max-width: 560px;
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 6px 6px 6px 20px;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .dict-search-form:focus-within {
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(166, 166, 166, 0.08);
    }

    .dict-search-icon {
        color: var(--text-muted);
        font-size: 16px;
        margin-right: 12px;
    }

    .dict-search-input {
        flex: 1;
        border: none;
        background: transparent;
        color: var(--text-main);
        font-size: 15px;
        padding: 12px 0;
        outline: none;
        min-width: 0;
    }

    .dict-search-input::placeholder {
        color: var(--text-muted);
        opacity: 0.7;
    }

    .dict-search-clear {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        color: var(--text-muted);
        background: transparent;
        border: none;
        cursor: pointer;
        border-radius: 8px;
        transition: all 0.2s ease;
        flex-shrink: 0;
    }

    .dict-search-clear:hover {
        background: rgba(255, 255, 255, 0.06);
        color: var(--text-main);
    }

    .dict-hero-stats {
        margin-top: 28px;
    }

    .dict-stat {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 2px;
    }

    .dict-stat-number {
        font-size: 22px;
        font-weight: 800;
        color: var(--primary);
    }

    .dict-stat-label {
        font-size: 13px;
        color: var(--text-muted);
    }

    /* ============================================
    LISTADO
    ============================================ */
    .dict-list-section {
        padding: 40px 5% 100px;
        background: var(--bg-base);
    }

    .dict-container {
        max-width: 1200px;
        margin: 0 auto;
    }

    .dict-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
        padding: 80px 20px;
        color: var(--text-muted);
    }

    .dict-empty[hidden] {
        display: none;
    }

    .dict-empty i {
        font-size: 40px;
        opacity: 0.5;
    }

    .dict-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 20px;
    }

    .dict-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 22px;
        transition: transform 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .dict-card:hover {
        transform: translateY(-4px);
        border-color: rgba(166, 166, 166, 0.3);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
    }

    .dict-card[hidden] {
        display: none;
    }

    .dict-card-words {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .dict-word-block {
        display: flex;
        flex-direction: column;
        gap: 4px;
        min-width: 0;
    }

    .dict-word-lang {
        font-size: 11px;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .dict-word-text {
        font-size: 18px;
        font-weight: 700;
        line-height: 1.35;
        color: var(--text-main);
        word-break: normal;
        overflow-wrap: normal;
        hyphens: none;
    }

    .dict-word-highlight {
        color: var(--primary);
    }

    .dict-card-arrow {
        align-self: flex-start;
        color: var(--text-muted);
        font-size: 14px;
        transform: rotate(90deg);
        opacity: 0.6;
    }

    /* ============================================
    ANIMACIONES
    ============================================ */
    .animate-on-scroll {
        opacity: 0;
        animation: fadeInUpDict 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    @keyframes fadeInUpDict {
        from {
            opacity: 0;
            transform: translateY(30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* ============================================
    RESPONSIVE
    ============================================ */
    @media (max-width: 768px) {
        .dict-hero-modern {
            padding: 50px 5% 40px;
        }

        .dict-hero-title {
            font-size: 34px;
        }

        .dict-hero-desc {
            font-size: 15px;
        }

        .dict-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

{{-- ============================================
SCRIPT
============================================ --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {

        // ============================================
        // ANIMACIONES AL SCROLL (Intersection Observer)
        // ============================================
        const animateElements = document.querySelectorAll('.animate-on-scroll');

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -30px 0px'
        });

        animateElements.forEach(el => observer.observe(el));

        // ============================================
        // BÚSQUEDA EN VIVO
        // ============================================
        const searchInput = document.getElementById('dictionarySearch');
        const clearBtn = document.getElementById('dictionaryClear');
        const getRows = () => [...document.querySelectorAll('[data-dictionary-row]')];
        const visibleCount = document.getElementById('dictionaryVisibleCount');
        const emptyState = document.getElementById('dictionaryEmpty');

        searchInput.addEventListener('input', (event) => {
            const term = event.target.value.trim().toLowerCase();
            clearBtn.hidden = term.length === 0;

            let visible = 0;
            getRows().forEach((row) => {
                const matches = row.dataset.search.includes(term);
                row.hidden = !matches;
                if (matches) visible++;
            });

            visibleCount.textContent = visible;
            emptyState.hidden = visible !== 0;
        });

        clearBtn.addEventListener('click', () => {
            searchInput.value = '';
            searchInput.dispatchEvent(new Event('input'));
            searchInput.focus();
        });

    });
</script>
<script src="{{ asset('js/offline-dictionary.js') }}" defer></script>

@endsection
