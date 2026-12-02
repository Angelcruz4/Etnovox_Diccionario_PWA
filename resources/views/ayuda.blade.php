@extends('layouts.base')
@section('title', 'Centro de Ayuda | EtnoVox')
@section('contenido')

<section class="help-hero">
    <div class="help-hero-bg">
        <div class="help-hero-gradient"></div>
        <div class="help-hero-pattern"></div>
        <div class="help-glow-orb orb-1"></div>
        <div class="help-glow-orb orb-2"></div>
    </div>

    <div class="help-hero-content">
        <div class="help-hero-badge animate-on-scroll">
            <i class="bi bi-question-circle-fill"></i>
            <span>Centro de Ayuda</span>
        </div>

        <h1 class="help-hero-title animate-on-scroll" style="animation-delay: 0.1s;">
            ¿Cómo podemos <span class="help-highlight">ayudarte</span>?
        </h1>

        <p class="help-hero-desc animate-on-scroll" style="animation-delay: 0.2s;">
            Encuentra respuestas a las preguntas más frecuentes sobre el uso
            del sitio web de EtnoVox.
        </p>

        <div class="help-search-wrapper animate-on-scroll" style="animation-delay: 0.3s;">
            <div class="help-search-box">
                <i class="bi bi-search"></i>
                <input type="text" id="helpSearch" placeholder="Buscar en el centro de ayuda..." class="help-search-input">
                <button class="help-search-clear" id="clearSearch" style="display: none;">
                    <i class="bi bi-x"></i>
                </button>
            </div>
        </div>

        <div class="help-stats animate-on-scroll" style="animation-delay: 0.4s;">
            <span class="help-stat-number">8</span>
            <span class="help-stat-label">preguntas frecuentes</span>
        </div>
    </div>
</section>

{{-- ============================================
SECCIÓN: ACOORDIÓN VERTICAL (NUEVO DISEÑO)
============================================ --}}
<section class="help-accordion-section">
    <div class="help-accordion-container">
        <div class="help-accordion-header animate-on-scroll">
            <span class="help-section-badge">Preguntas Frecuentes</span>
            <h2>Todo lo que <span class="help-section-highlight">necesitas saber</span></h2>
            <p>Respuestas rápidas a las dudas más comunes sobre EtnoVox.</p>
        </div>

        <div class="help-accordion" id="helpAccordion">
            @php
                $faqs = [
                    [
                        'icon' => 'bi-globe2',
                        'question' => '¿Qué puedo hacer desde el sitio web?',
                        'answer' => 'Desde el sitio web puedes conocer EtnoVox, consultar los planes disponibles, registrarte, iniciar sesión, administrar tu cuenta y descargar la aplicación.'
                    ],
                    [
                        'icon' => 'bi-person-plus',
                        'question' => '¿Cómo creo una cuenta?',
                        'answer' => 'Haz clic en <strong>Registrarse</strong> y completa el formulario con tus datos. Posteriormente podrás iniciar sesión utilizando tu correo electrónico y contraseña.'
                    ],
                    [
                        'icon' => 'bi-key',
                        'question' => 'Olvidé mi contraseña',
                        'answer' => 'Si olvidaste tu contraseña, utiliza la opción de recuperación disponible en el inicio de sesión para restablecer tu acceso.'
                    ],
                    [
                        'icon' => 'bi-download',
                        'question' => '¿Cómo descargo la aplicación?',
                        'answer' => 'En la sección <strong>Descargar</strong> encontrarás la versión más reciente de la aplicación para Android e iOS.'
                    ],
                    [
                        'icon' => 'bi-tags',
                        'question' => '¿Qué incluyen los planes?',
                        'answer' => 'Cada plan ofrece diferentes beneficios y características. Puedes consultar la sección <strong>Planes</strong> para comparar las opciones disponibles.'
                    ],
                    [
                        'icon' => 'bi-person-gear',
                        'question' => '¿Cómo actualizo mi cuenta?',
                        'answer' => 'Después de iniciar sesión, entra en <strong>Administrar cuenta</strong> para modificar tu información personal.'
                    ],
                    [
                        'icon' => 'bi-shield-check',
                        'question' => '¿Mis datos están protegidos?',
                        'answer' => 'Sí. EtnoVox protege la información de los usuarios y trata los datos conforme al Aviso de Privacidad y los Términos de Servicio.'
                    ],
                    [
                        'icon' => 'bi-bug',
                        'question' => '¿Encontraste un problema?',
                        'answer' => 'Si detectas algún error o tienes una sugerencia, agradecemos que nos contactes mediante nuestros canales oficiales para ayudarnos a mejorar la plataforma.'
                    ]
                ];
            @endphp

            @foreach ($faqs as $index => $faq)
                <div class="help-accordion-item" data-index="{{ $index }}">
                    <button class="help-accordion-btn" data-target="{{ $index }}">
                        <span class="help-accordion-icon"><i class="bi {{ $faq['icon'] }}"></i></span>
                        <span class="help-accordion-text">{{ $faq['question'] }}</span>
                        <span class="help-accordion-arrow">
                            <i class="bi bi-chevron-down"></i>
                        </span>
                    </button>
                    <div class="help-accordion-panel">
                        <div class="help-accordion-content">
                            <p>{!! $faq['answer'] !!}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================================
SECCIÓN: CONTACTO (CTA)
============================================ --}}
<section class="help-contact-section">
    <div class="help-contact-card animate-on-scroll glass-effect">
        <div class="help-contact-glow"></div>
        <div class="help-contact-icon">
            <i class="bi bi-chat-dots"></i>
        </div>
        <h2>¿No encontraste lo que buscabas?</h2>
        <p>Contáctanos directamente y te ayudaremos a resolver tu duda.</p>
        <div class="help-contact-buttons">
            <a  class="help-contact-btn">
                <i class="bi bi-envelope"></i>
                etnovox1@gmail.com
            </a>
            <a href="{{ route('nosotros') }}" class="help-contact-btn-outline">
                <i class="bi bi-people"></i>
                Sobre nosotros
            </a>
        </div>
    </div>
</section>

{{-- ============================================
ESTILOS EXCLUSIVOS
============================================ --}}
<style>
    /* ============================================
    HERO DE AYUDA
    ============================================ */
    .help-hero {
        position: relative;
        padding: 80px 5% 60px;
        min-height: 60vh;
        display: flex;
        align-items: center;
        overflow: hidden;
        background: var(--bg-base);
    }

    .help-hero-bg {
        position: absolute;
        inset: 0;
        z-index: 0;
    }

    .help-hero-gradient {
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse at 30% 50%, rgba(166, 166, 166, 0.06) 0%, transparent 60%);
    }

    .help-hero-pattern {
        position: absolute;
        inset: 0;
        background-image:
            radial-gradient(circle at 20% 30%, rgba(166, 166, 166, 0.03) 0%, transparent 50%),
            radial-gradient(circle at 80% 70%, rgba(166, 166, 166, 0.02) 0%, transparent 50%);
    }

    .help-glow-orb {
        position: absolute;
        border-radius: 50%;
        filter: blur(80px);
        opacity: 0.15;
        animation: pulseGlowHelp 4s ease-in-out infinite;
    }

    .help-glow-orb.orb-1 {
        width: 350px;
        height: 350px;
        background: rgba(166, 166, 166, 0.12);
        top: -80px;
        right: -30px;
    }

    .help-glow-orb.orb-2 {
        width: 250px;
        height: 250px;
        background: rgba(242, 242, 242, 0.06);
        bottom: -50px;
        left: 20%;
        animation-delay: 1.5s;
    }

    @keyframes pulseGlowHelp {

        0%,
        100% {
            opacity: 0.15;
            transform: scale(1);
        }

        50% {
            opacity: 0.25;
            transform: scale(1.05);
        }
    }

    .help-hero-content {
        position: relative;
        z-index: 2;
        max-width: 700px;
        margin: 0 auto;
        text-align: center;
    }

    .help-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 8px 20px;
        background: rgba(166, 166, 166, 0.08);
        border: 1px solid rgba(166, 166, 166, 0.1);
        border-radius: 100px;
        font-size: 13px;
        font-weight: 500;
        color: var(--text-muted);
        margin-bottom: 24px;
        backdrop-filter: blur(10px);
    }

    .help-hero-badge i {
        font-size: 16px;
        color: var(--primary);
    }

    .help-hero-title {
        font-size: 48px;
        font-weight: 900;
        font-family: 'Montserrat', sans-serif;
        color: var(--text-main);
        letter-spacing: -1.5px;
        line-height: 1.1;
        margin-bottom: 16px;
    }

    .help-highlight {
        background: linear-gradient(135deg, var(--text-main), var(--primary));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .help-hero-desc {
        font-size: 18px;
        color: var(--text-muted);
        line-height: 1.7;
        margin-bottom: 32px;
        max-width: 540px;
        margin-left: auto;
        margin-right: auto;
    }

    /* ============================================
    BUSCADOR
    ============================================ */
    .help-search-wrapper {
        max-width: 500px;
        margin: 0 auto 32px;
    }

    .help-search-box {
        display: flex;
        align-items: center;
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 4px 6px 4px 16px;
        transition: all 0.3s ease;
    }

    .help-search-box:focus-within {
        border-color: var(--text-main);
        box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.04);
    }

    .help-search-box i {
        color: var(--text-muted);
        font-size: 18px;
        opacity: 0.6;
    }

    .help-search-input {
        flex: 1;
        background: transparent;
        border: none;
        padding: 12px 12px;
        color: var(--text-main);
        font-size: 15px;
        font-weight: 500;
        outline: none;
        min-width: 0;
    }

    .help-search-input::placeholder {
        color: var(--text-muted);
        opacity: 0.5;
    }

    .help-search-clear {
        background: none;
        border: none;
        color: var(--text-muted);
        cursor: pointer;
        padding: 8px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
    }

    .help-search-clear:hover {
        background: rgba(255, 255, 255, 0.05);
        color: var(--text-main);
    }

    .help-search-clear i {
        font-size: 16px;
    }

    .help-stats {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 18px;
        background: rgba(166, 166, 166, 0.04);
        border: 1px solid rgba(166, 166, 166, 0.06);
        border-radius: 100px;
    }

    .help-stat-number {
        font-size: 18px;
        font-weight: 800;
        color: var(--text-main);
        font-family: 'Montserrat', sans-serif;
    }

    .help-stat-label {
        font-size: 13px;
        color: var(--text-muted);
        font-weight: 500;
    }

    /* ============================================
    ACOORDIÓN VERTICAL MODERNO
    ============================================ */
    .help-accordion-section {
        padding: 60px 5% 80px;
        max-width: 900px;
        margin: 0 auto;
    }

    .help-accordion-header {
        text-align: center;
        max-width: 700px;
        margin: 0 auto 48px;
    }

    .help-section-badge {
        display: inline-block;
        padding: 4px 16px;
        background: rgba(166, 166, 166, 0.08);
        border: 1px solid rgba(166, 166, 166, 0.1);
        border-radius: 100px;
        font-size: 12px;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 12px;
    }

    .help-accordion-header h2 {
        font-size: 36px;
        font-weight: 800;
        font-family: 'Montserrat', sans-serif;
        color: var(--text-main);
        letter-spacing: -1px;
        margin-bottom: 8px;
    }

    .help-section-highlight {
        background: linear-gradient(135deg, var(--text-main), var(--primary));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .help-accordion-header p {
        color: var(--text-muted);
        font-size: 16px;
    }

    /* ACOORDIÓN */
    .help-accordion {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .help-accordion-item {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 14px;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .help-accordion-item:hover {
        border-color: var(--text-muted);
    }

    .help-accordion-item.active {
        border-color: var(--primary);
        box-shadow: 0 8px 30px rgba(166, 166, 166, 0.05);
    }

    .help-accordion-btn {
        width: 100%;
        padding: 18px 24px;
        background: none;
        border: none;
        color: var(--text-main);
        display: flex;
        align-items: center;
        gap: 14px;
        cursor: pointer;
        font-size: 16px;
        font-weight: 600;
        text-align: left;
        font-family: 'Inter', sans-serif;
        transition: all 0.3s ease;
    }

    .help-accordion-btn:hover {
        background: rgba(255, 255, 255, 0.02);
    }

    .help-accordion-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: rgba(166, 166, 166, 0.06);
        color: var(--primary);
        flex-shrink: 0;
        transition: all 0.3s ease;
    }

    .help-accordion-item.active .help-accordion-icon {
        background: rgba(166, 166, 166, 0.12);
    }

    .help-accordion-icon i {
        font-size: 16px;
    }

    .help-accordion-text {
        flex: 1;
    }

    .help-accordion-arrow {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.03);
        color: var(--text-muted);
        transition: all 0.3s ease;
        flex-shrink: 0;
    }

    .help-accordion-item.active .help-accordion-arrow {
        transform: rotate(180deg);
        background: rgba(166, 166, 166, 0.08);
    }

    .help-accordion-arrow i {
        font-size: 16px;
    }

    .help-accordion-panel {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .help-accordion-item.active .help-accordion-panel {
        max-height: 500px;
    }

    .help-accordion-content {
        padding: 0 24px 24px;
    }

    .help-accordion-content p {
        color: var(--text-muted);
        line-height: 1.8;
        font-size: 15px;
        margin: 0;
    }

    .help-accordion-content p strong {
        color: var(--text-main);
    }

    /* ============================================
    SECCIÓN CONTACTO
    ============================================ */
    .help-contact-section {
        padding: 40px 5% 80px;
        max-width: 800px;
        margin: 0 auto;
    }

    .help-contact-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 24px;
        padding: 48px 40px;
        text-align: center;
        position: relative;
        overflow: hidden;
        transition: all 0.4s ease;
    }

    .help-contact-card:hover {
        transform: translateY(-4px);
        border-color: var(--text-muted);
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    }

    .help-contact-glow {
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse at center, rgba(166, 166, 166, 0.03) 0%, transparent 70%);
        pointer-events: none;
    }

    .help-contact-icon {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background: rgba(166, 166, 166, 0.06);
        border: 1px solid rgba(166, 166, 166, 0.08);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
        font-size: 28px;
        color: var(--primary);
    }

    .help-contact-card h2 {
        font-size: 28px;
        font-weight: 800;
        font-family: 'Montserrat', sans-serif;
        color: var(--text-main);
        margin-bottom: 8px;
        position: relative;
    }

    .help-contact-card p {
        color: var(--text-muted);
        font-size: 16px;
        margin-bottom: 24px;
        position: relative;
    }

    .help-contact-buttons {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 12px;
        position: relative;
    }

    .help-contact-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 12px 28px;
        background: var(--primary);
        color: var(--bg-base);
        border-radius: 12px;
        font-weight: 700;
        font-size: 15px;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .help-contact-btn:hover {
        background: var(--text-main);
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(242, 242, 242, 0.1);
    }

    .help-contact-btn-outline {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 12px 28px;
        background: transparent;
        color: var(--text-main);
        border: 1.5px solid var(--border-color);
        border-radius: 12px;
        font-weight: 700;
        font-size: 15px;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .help-contact-btn-outline:hover {
        border-color: var(--text-main);
        transform: translateY(-2px);
        background: rgba(255, 255, 255, 0.03);
    }

    /* ============================================
    ANIMACIONES
    ============================================ */
    .animate-on-scroll {
        opacity: 0;
        animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(40px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .glass-effect {
        background: rgba(26, 26, 26, 0.6);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.06);
    }

    /* ============================================
    RESPONSIVE
    ============================================ */
    @media (max-width: 768px) {
        .help-hero {
            padding: 60px 5% 40px;
            min-height: auto;
        }

        .help-hero-title {
            font-size: 30px;
        }

        .help-hero-desc {
            font-size: 15px;
        }

        .help-accordion-section {
            padding: 40px 4% 60px;
        }

        .help-accordion-header h2 {
            font-size: 28px;
        }

        .help-accordion-btn {
            font-size: 14px;
            padding: 14px 18px;
            gap: 12px;
        }

        .help-accordion-icon {
            width: 30px;
            height: 30px;
            font-size: 13px;
        }

        .help-accordion-icon i {
            font-size: 13px;
        }

        .help-accordion-content {
            padding: 0 18px 18px;
        }

        .help-accordion-content p {
            font-size: 14px;
        }

        .help-contact-card {
            padding: 32px 20px;
        }

        .help-contact-card h2 {
            font-size: 24px;
        }

        .help-contact-buttons {
            flex-direction: column;
            align-items: center;
        }

        .help-contact-btn,
        .help-contact-btn-outline {
            width: 100%;
            justify-content: center;
        }

        .help-glow-orb.orb-1 {
            width: 200px;
            height: 200px;
        }

        .help-glow-orb.orb-2 {
            width: 150px;
            height: 150px;
        }
    }

    @media (max-width: 480px) {
        .help-hero-title {
            font-size: 24px;
        }

        .help-hero-badge {
            font-size: 11px;
            padding: 6px 14px;
        }

        .help-search-box {
            padding: 2px 4px 2px 12px;
        }

        .help-search-input {
            font-size: 13px;
            padding: 8px 8px;
        }

        .help-accordion-btn {
            font-size: 13px;
            padding: 12px 14px;
            gap: 10px;
        }

        .help-accordion-icon {
            width: 26px;
            height: 26px;
        }

        .help-accordion-icon i {
            font-size: 12px;
        }

        .help-accordion-arrow {
            width: 26px;
            height: 26px;
        }

        .help-accordion-arrow i {
            font-size: 13px;
        }

        .help-accordion-content {
            padding: 0 14px 14px;
        }

        .help-accordion-content p {
            font-size: 13px;
        }

        .help-stat-number {
            font-size: 15px;
        }
    }
</style>

{{-- ============================================
SCRIPT CORREGIDO
============================================ --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {

        // ============================================
        // 1. ACOORDIÓN - TOGGLE (SOLO UNO ABIERTO)
        // ============================================
        const accordionItems = document.querySelectorAll('.help-accordion-item');

        accordionItems.forEach((item) => {
            const btn = item.querySelector('.help-accordion-btn');

            btn.addEventListener('click', function() {
                const isActive = item.classList.contains('active');

                // Cerrar TODOS los demás
                accordionItems.forEach(i => {
                    i.classList.remove('active');
                });

                // Si NO estaba activo, abrirlo
                if (!isActive) {
                    item.classList.add('active');
                }
            });
        });

        // ============================================
        // 2. BUSCADOR DE AYUDA
        // ============================================
        const searchInput = document.getElementById('helpSearch');
        const clearBtn = document.getElementById('clearSearch');

        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const query = this.value.toLowerCase().trim();

                clearBtn.style.display = query ? 'flex' : 'none';

                let firstMatch = null;

                accordionItems.forEach((item) => {
                    const text = item.querySelector('.help-accordion-text').textContent.toLowerCase();
                    const answer = item.querySelector('.help-accordion-content p')?.textContent
                        .toLowerCase() || '';

                    const matches = text.includes(query) || answer.includes(query);

                    if (matches) {
                        item.style.display = 'block';
                        if (!firstMatch && query) {
                            firstMatch = item;
                        }
                    } else {
                        item.style.display = 'none';
                        item.classList.remove('active');
                    }
                });

                // Si hay búsqueda, abrir el primer resultado
                if (firstMatch) {
                    accordionItems.forEach(i => i.classList.remove('active'));
                    firstMatch.classList.add('active');
                }

                // Si no hay query, mostrar todos y cerrar todos
                if (!query) {
                    accordionItems.forEach(i => {
                        i.style.display = 'block';
                        i.classList.remove('active');
                    });
                }
            });

            clearBtn.addEventListener('click', function() {
                searchInput.value = '';
                this.style.display = 'none';
                searchInput.dispatchEvent(new Event('input'));
                searchInput.focus();
            });
        }

        // ============================================
        // 3. ANIMACIONES AL SCROLL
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

    });
</script>

@endsection