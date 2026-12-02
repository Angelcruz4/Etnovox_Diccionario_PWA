@extends('layouts.base')
@section('title', 'EtnoVox - Rompe la barrera del idioma')

@section('contenido')
    {{-- ============================================
    HERO - CON ANIMACIONES Y GLASSMORPHISM
    ============================================ --}}
    <section class="hero-modern">
        <div class="hero-modern-bg">
            <div class="hero-modern-gradient"></div>
            <div class="hero-modern-pattern"></div>
            <div class="hero-glow-orb orb-1"></div>
            <div class="hero-glow-orb orb-2"></div>
            <div class="hero-glow-orb orb-3"></div>
        </div>

        <div class="hero-modern-content animate-on-scroll">
            <div class="hero-modern-badge animate-on-scroll" style="animation-delay: 0.1s;">
                <span class="hero-badge-dot"></span>
                <span>Traducción IA en tiempo real</span>
            </div>

            <h1 class="hero-modern-title animate-on-scroll" style="animation-delay: 0.2s;">
                Rompe la <span class="hero-highlight">barrera del idioma</span>
                <br>con inteligencia artificial.
            </h1>

            <p class="hero-modern-desc animate-on-scroll" style="animation-delay: 0.3s;">
                Traduce entre <strong>Español</strong> y <strong>Tzeltal</strong> al instante. 
                Comunicación fluida y precisa sin importar el idioma.
            </p>

            <div class="hero-modern-actions animate-on-scroll" style="animation-delay: 0.4s;">
                <a href="{{ route('descargar') }}" class="btn-hero-primary btn-hero-large btn-glow">
                    <i class="bi bi-download"></i>
                    Probar gratis
                </a>
                <a href="#planes" class="btn-hero-outline btn-hero-large">
                    <i class="bi bi-grid-3x3-gap-fill"></i>
                    Ver planes
                </a>
            </div>

            <div class="hero-modern-stats animate-on-scroll" style="animation-delay: 0.5s;">
                <div class="hero-stat">
                    <span class="hero-stat-number" data-count="2">0</span>
                    <span class="hero-stat-label">Idiomas disponibles</span>
                </div>
                <div class="hero-stat-divider"></div>
                <div class="hero-stat">
                    <span class="hero-stat-number" data-count="100">0</span>
                    <span class="hero-stat-label">% Privacidad garantizada</span>
                </div>
                <div class="hero-stat-divider"></div>
                <div class="hero-stat">
                    <span class="hero-stat-number" data-count="24">0</span>
                    <span class="hero-stat-label">/7 Disponible siempre</span>
                </div>
            </div>

            <p class="hero-modern-legal animate-on-scroll" style="animation-delay: 0.6s;">
                Sin compromiso. Prueba gratis y luego elige el plan que mejor se adapte a ti.
                <a href="{{ route('terminos') }}">Términos aplicables</a>
            </p>
        </div>

        {{-- Collage de bordados con animación --}}
        <div class="hero-collage-modern">
            <div class="collage-item img-1 animate-float" style="animation-delay: 0s;">
                <img src="{{ asset('img/bordado.png') }}" alt="Bordado 1">
            </div>
            <div class="collage-item img-2 animate-float" style="animation-delay: 0.8s;">
                <img src="{{ asset('img/bordado1.png') }}" alt="Bordado 2">
            </div>
            <div class="collage-item img-3 animate-float" style="animation-delay: 1.6s;">
                <img src="{{ asset('img/bordado2.png') }}" alt="Bordado 3">
            </div>
            <div class="collage-item img-4 animate-float" style="animation-delay: 0.4s;">
                <img src="{{ asset('img/bordado3.png') }}" alt="Bordado 4">
            </div>
            <div class="collage-item img-5 animate-float" style="animation-delay: 1.2s;">
                <img src="{{ asset('img/bordado4.avif') }}" alt="Bordado 5">
            </div>
            <div class="collage-item img-6 animate-float" style="animation-delay: 2s;">
                <img src="{{ asset('img/bordado.png') }}" alt="Bordado 6">
            </div>
        </div>

        {{-- Iconos flotantes decorativos --}}
        <div class="floating-icons">
            <div class="float-icon" style="top: 12%; left: 8%; animation-delay: 0s;">
                <i class="bi bi-mic"></i>
            </div>
            <div class="float-icon" style="top: 25%; right: 12%; animation-delay: 1.5s;">
                <i class="bi bi-translate"></i>
            </div>
            <div class="float-icon" style="bottom: 20%; left: 5%; animation-delay: 3s;">
                <i class="bi bi-globe-americas"></i>
            </div>
            <div class="float-icon" style="bottom: 30%; right: 8%; animation-delay: 2s;">
                <i class="bi bi-chat-dots"></i>
            </div>
        </div>
    </section>

    {{-- ============================================
    SECCIÓN: INFORMACIÓN DEL PROYECTO
    ============================================ --}}
    <section class="project-overview-section">
        <div class="section-header animate-on-scroll">
            <span class="section-badge">¿De qué trata?</span>
            <h2>EtnoVox es una solución para <span class="section-highlight">conectar culturas y lenguas</span></h2>
            <p>Una plataforma pensada para facilitar la comunicación entre personas que hablan español y tzeltal, promoviendo la inclusión, el respeto y la comprensión cultural.</p>
        </div>

        <div class="project-overview-grid">
            <div class="project-overview-card animate-on-scroll" style="animation-delay: 0s;">
                <div class="project-overview-icon">
                    <i class="bi bi-translate"></i>
                </div>
                <h3>Traducción inteligente</h3>
                <p>Permite traducir texto y voz entre español y tzeltal para mejorar la comunicación diaria, académica y comunitaria.</p>
            </div>

            <div class="project-overview-card animate-on-scroll" style="animation-delay: 0.1s;">
                <div class="project-overview-icon">
                    <i class="bi bi-people-fill"></i>
                </div>
                <h3>Inclusión social</h3>
                <p>Busca reducir la brecha lingüística y hacer visible la riqueza de las lenguas originarias en México y en la vida cotidiana.</p>
            </div>

            <div class="project-overview-card animate-on-scroll" style="animation-delay: 0.2s;">
                <div class="project-overview-icon">
                    <i class="bi bi-lightning-charge"></i>
                </div>
                <h3>Acceso práctico</h3>
                <p>Diseñado para ser fácil de usar, útil en la vida real y accesible para comunidades, estudiantes, profesionistas y familias.</p>
            </div>
        </div>
    </section>

    {{-- ============================================
    SECCIÓN: COMPARATIVA CON GLASSMORPHISM
    ============================================ --}}
    <section class="comparison-modern">
        <div class="section-header animate-on-scroll">
            <span class="section-badge">Comparativa</span>
            <h2>Nota la <span class="section-highlight">diferencia</span></h2>
            <p>Conoce las características de cada plan y elige el que mejor se adapte a ti.</p>
        </div>

        <div class="comparison-table-wrapper animate-on-scroll glass-effect" style="animation-delay: 0.2s;">
            <div class="table-scroll">
                <table class="comparison-table-modern">
                    <thead>
                        <tr>
                            <th>Característica</th>
                            @foreach ($planes as $plan)
                                <th>
                                    <span class="plan-th-name">{{ $plan->name }}</span>
                                    @if ($plan->price == 0)
                                        <span class="plan-th-badge free">Gratuito</span>
                                    @else
                                        <span class="plan-th-badge paid">De pago</span>
                                    @endif
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <i class="bi bi-mic"></i>
                                Traducciones de voz
                            </td>
                            @foreach ($planes as $plan)
                                <td>
                                    @if ($plan->voice_limit == 0)
                                        <span class="feature-unlimited-modern">
                                            <i class="bi bi-infinity"></i> Ilimitado
                                        </span>
                                    @else
                                        {{ $plan->voice_limit }}
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <td>
                                <i class="bi bi-pencil"></i>
                                Traducciones de texto
                            </td>
                            @foreach ($planes as $plan)
                                <td>
                                    @if ($plan->text_limit == 0)
                                        <span class="feature-unlimited-modern">
                                            <i class="bi bi-infinity"></i> Ilimitado
                                        </span>
                                    @else
                                        {{ $plan->text_limit }}
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="scroll-indicator">
                <i class="bi bi-arrow-left-right"></i>
                <span>Desliza para ver más</span>
            </div>
        </div>
    </section>

    {{-- ============================================
    SECCIÓN: PLANES CON ANIMACIONES
    ============================================ --}}
    <section class="plans-modern" id="planes">
        <div class="section-header animate-on-scroll">
            <span class="section-badge">Planes</span>
            <h2>Elige el plan <span class="section-highlight">perfecto</span> para ti</h2>
            <p>Sin compromiso, cancela cuando quieras. Empieza gratis y escala cuando lo necesites.</p>
        </div>

        <div class="plans-modern-grid">
            @forelse($planes as $index => $plan)
                @php
                    $isPopular = $plan->slug === 'pro';
                    $isFree = $plan->price == 0;
                    $delay = $index * 0.15;
                @endphp

                <div class="plan-modern-card {{ $isPopular ? 'plan-popular' : '' }} {{ $isFree ? 'plan-free' : '' }} animate-on-scroll" 
                     style="animation-delay: {{ $delay }}s;">
                    @if ($isPopular)
                        <div class="plan-popular-badge">Más popular</div>
                    @endif

                    <div class="plan-modern-header">
                        <div class="plan-modern-icon">
                            @if ($isFree)
                                <i class="bi bi-box"></i>
                            @else
                                <i class="bi bi-star-fill"></i>
                            @endif
                        </div>
                        <h3 class="plan-modern-name">{{ $plan->name }}</h3>
                        <p class="plan-modern-desc">{{ $plan->description ?? 'Sin descripción' }}</p>
                    </div>

                    <div class="plan-modern-price">
                        @if ($isFree)
                            <span class="plan-price-free-modern">Gratuito</span>
                            <span class="plan-price-period">siempre</span>
                        @else
                            <span class="plan-price-amount-modern">${{ number_format($plan->price, 2) }}</span>
                            <span class="plan-price-period">/ mes</span>
                        @endif
                    </div>

                    <ul class="plan-modern-features">
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            <span>
                                @if ($plan->voice_limit == 0)
                                    <strong>Ilimitado</strong> traducciones de voz
                                @else
                                    {{ $plan->voice_limit }} traducciones de voz
                                @endif
                            </span>
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            <span>
                                @if ($plan->text_limit == 0)
                                    <strong>Ilimitado</strong> traducciones de texto
                                @else
                                    {{ $plan->text_limit }} traducciones de texto
                                @endif
                            </span>
                        </li>
                    </ul>

                    <div class="plan-modern-action">
                        @if ($isFree)
                            <a href="{{ route('register') }}" class="btn-plan-free">
                                <i class="bi bi-person-plus"></i>
                                Crear cuenta gratis
                            </a>
                        @else
                            @auth
                                <a href="{{ route('checkout', ['plan_id' => $plan->id]) }}" class="btn-plan-primary btn-glow">
                                    <i class="bi bi-cart-check"></i>
                                    Obtener {{ $plan->name }}
                                </a>
                            @else
                                <a href="{{ route('login', ['redirect_to' => 'checkout', 'plan_id' => $plan->id]) }}" class="btn-plan-primary">
                                    <i class="bi bi-box-arrow-in-right"></i>
                                    Iniciar sesión
                                </a>
                            @endauth
                        @endif
                    </div>
                </div>
            @empty
                <div class="plans-empty">
                    <i class="bi bi-tags"></i>
                    <p>No hay planes disponibles</p>
                </div>
            @endforelse
        </div>
    </section>

    {{-- ============================================
    SECCIÓN: BENEFICIOS CON HOVER EFFECTS
    ============================================ --}}
    <section class="benefits-section">
        <div class="section-header animate-on-scroll">
            <span class="section-badge">Beneficios</span>
            <h2>¿Por qué <span class="section-highlight">EtnoVox</span>?</h2>
            <p>La herramienta que necesitas para comunicarte sin barreras lingüísticas.</p>
        </div>

        <div class="benefits-grid">
            <div class="benefit-card animate-on-scroll" style="animation-delay: 0s;">
                <div class="benefit-icon">
                    <i class="bi bi-shield-check"></i>
                </div>
                <h3>Privacidad total</h3>
                <p>Tus conversaciones están protegidas. No almacenamos datos sensibles.</p>
            </div>

            <div class="benefit-card animate-on-scroll" style="animation-delay: 0.1s;">
                <div class="benefit-icon">
                    <i class="bi bi-clock-history"></i>
                </div>
                <h3>Traducción instantánea</h3>
                <p>Resultados en tiempo real para que la comunicación fluya sin interrupciones.</p>
            </div>

            <div class="benefit-card animate-on-scroll" style="animation-delay: 0.2s;">
                <div class="benefit-icon">
                    <i class="bi bi-phone"></i>
                </div>
                <h3>Disponible en móvil</h3>
                <p>Lleva EtnoVox en tu bolsillo. Disponible para iOS y Android.</p>
            </div>

            <div class="benefit-card animate-on-scroll" style="animation-delay: 0.3s;">
                <div class="benefit-icon">
                    <i class="bi bi-translate"></i>
                </div>
                <h3>IA especializada</h3>
                <p>Modelos de lenguaje entrenados específicamente para traducción precisa.</p>
            </div>
        </div>
    </section>

    {{-- ============================================
    SECCIÓN: CTA FINAL CON EFECTO PARALLAX
    ============================================ --}}
    <section class="cta-section">
        <div class="cta-content animate-on-scroll glass-effect">
            <div class="cta-glow"></div>
            <h2>¿Listo para <span class="cta-highlight">romper barreras</span>?</h2>
            <p>Únete a cientos de usuarios que ya confían en EtnoVox para comunicarse sin límites.</p>
            <a href="{{ route('register') }}" class="btn-cta-primary btn-glow">
                <i class="bi bi-rocket-takeoff"></i>
                Comenzar ahora
            </a>
            <span class="cta-legal">Sin tarjeta de crédito requerida</span>
        </div>
    </section>

    {{-- ============================================
    ESTILOS CON MICRO-INTERACCIONES
    ============================================ --}}
    <style>
        /* ============================================
        ANIMACIONES GLOBALES
        ============================================ */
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

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-12px) rotate(2deg); }
        }

        @keyframes floatIcon {
            0%, 100% { transform: translateY(0px) scale(1); opacity: 0.15; }
            50% { transform: translateY(-20px) scale(1.1); opacity: 0.25; }
        }

        @keyframes pulseGlow {
            0%, 100% { box-shadow: 0 0 20px rgba(242, 242, 242, 0.05); }
            50% { box-shadow: 0 0 40px rgba(242, 242, 242, 0.15); }
        }

        @keyframes shimmer {
            0% { background-position: -200% center; }
            100% { background-position: 200% center; }
        }

        /* ============================================
        CLASE PARA ANIMACIONES AL SCROLL
        ============================================ */
        .animate-on-scroll {
            opacity: 0;
            animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .animate-on-scroll.visible {
            opacity: 1;
        }

        /* ============================================
        GLASSMORPHISM
        ============================================ */
        .glass-effect {
            background: rgba(26, 26, 26, 0.6);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.06);
        }

        .btn-glow {
            position: relative;
            overflow: hidden;
        }

        .btn-glow::before {
            content: '';
            position: absolute;
            inset: -2px;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
            background-size: 200% 100%;
            animation: shimmer 3s infinite;
            border-radius: 50px;
            z-index: -1;
        }

        /* ============================================
        HERO - CON ANIMACIONES
        ============================================ */
        .hero-modern {
            position: relative;
            padding: 120px 5% 80px;
            min-height: 90vh;
            display: flex;
            align-items: center;
            overflow: hidden;
            background: var(--bg-base);
        }

        .hero-modern-bg {
            position: absolute;
            inset: 0;
            z-index: 0;
        }

        .hero-modern-gradient {
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse at 20% 50%, rgba(166, 166, 166, 0.08) 0%, transparent 60%);
        }

        .hero-modern-pattern {
            position: absolute;
            inset: 0;
            background-image: 
                radial-gradient(circle at 30% 40%, rgba(166, 166, 166, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 70% 60%, rgba(166, 166, 166, 0.02) 0%, transparent 50%);
        }

        .hero-glow-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.2;
            animation: pulseGlow 4s ease-in-out infinite;
        }

        .orb-1 {
            width: 400px;
            height: 400px;
            background: rgba(166, 166, 166, 0.15);
            top: -100px;
            right: -50px;
        }

        .orb-2 {
            width: 300px;
            height: 300px;
            background: rgba(242, 242, 242, 0.08);
            bottom: -50px;
            left: 20%;
            animation-delay: 1s;
        }

        .orb-3 {
            width: 200px;
            height: 200px;
            background: rgba(166, 166, 166, 0.1);
            top: 40%;
            right: 30%;
            animation-delay: 2s;
        }

        .hero-modern-content {
            position: relative;
            z-index: 2;
            max-width: 650px;
            flex-shrink: 0;
        }

        .hero-modern-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 8px 18px;
            background: rgba(166, 166, 166, 0.08);
            border: 1px solid rgba(166, 166, 166, 0.12);
            border-radius: 100px;
            font-size: 13px;
            font-weight: 500;
            color: var(--text-muted);
            margin-bottom: 28px;
            backdrop-filter: blur(10px);
        }

        .hero-badge-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #4ade80;
            animation: pulse-dot 2s ease-in-out infinite;
        }

        @keyframes pulse-dot {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(0.8); }
        }

        .hero-modern-title {
            font-size: 52px;
            font-weight: 900;
            letter-spacing: -2px;
            line-height: 1.08;
            color: var(--text-main);
            margin-bottom: 24px;
            font-family: 'Montserrat', sans-serif;
        }

        .hero-highlight {
            background: linear-gradient(135deg, var(--text-main), var(--primary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-modern-desc {
            font-size: 18px;
            color: var(--text-muted);
            line-height: 1.7;
            margin-bottom: 36px;
            max-width: 540px;
        }

        .hero-modern-desc strong {
            color: var(--text-main);
        }

        .hero-modern-actions {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 48px;
        }

        .btn-hero-large {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 16px 36px;
            font-size: 16px;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .btn-hero-large i {
            font-size: 18px;
            transition: transform 0.3s ease;
        }

        .btn-hero-large:hover i {
            transform: translateX(3px);
        }

        .btn-hero-primary.btn-hero-large {
            background: var(--text-main);
            color: var(--bg-base);
        }

        .btn-hero-primary.btn-hero-large:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 12px 40px rgba(242, 242, 242, 0.15);
        }

        .btn-hero-outline.btn-hero-large {
            background: transparent;
            color: var(--text-main);
            border: 1.5px solid var(--border-color);
        }

        .btn-hero-outline.btn-hero-large:hover {
            border-color: var(--text-main);
            background: rgba(255, 255, 255, 0.03);
            transform: translateY(-3px) scale(1.02);
        }

        .hero-modern-stats {
            display: flex;
            align-items: center;
            gap: 24px;
            margin-bottom: 28px;
            flex-wrap: wrap;
        }

        .hero-stat {
            display: flex;
            flex-direction: column;
        }

        .hero-stat-number {
            font-size: 28px;
            font-weight: 800;
            color: var(--text-main);
            font-family: 'Montserrat', sans-serif;
            letter-spacing: -1px;
            transition: all 0.3s ease;
        }

        .hero-stat-number:hover {
            transform: scale(1.05);
        }

        .hero-stat-label {
            font-size: 13px;
            color: var(--text-muted);
            font-weight: 500;
        }

        .hero-stat-divider {
            width: 1px;
            height: 36px;
            background: var(--border-color);
            opacity: 0.3;
        }

        .hero-modern-legal {
            font-size: 12px !important;
            color: var(--text-muted);
            opacity: 0.6;
        }

        .hero-modern-legal a {
            color: var(--text-main);
            text-decoration: underline;
            transition: opacity 0.3s ease;
        }

        .hero-modern-legal a:hover {
            opacity: 0.8;
        }

        /* ============================================
        COLLAGE DE BORDADOS CON ANIMACIONES
        ============================================ */
        .hero-collage-modern {
            position: absolute;
            right: -5%;
            top: 50%;
            transform: translateY(-50%) rotate(-15deg);
            display: grid;
            grid-template-columns: repeat(3, 170px);
            gap: 14px;
            z-index: 1;
            pointer-events: none;
        }

        .collage-item {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.6);
            transition: all 0.3s ease;
            pointer-events: auto;
            cursor: pointer;
        }

        .collage-item:hover {
            transform: scale(1.08) rotate(2deg) !important;
            z-index: 10;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.8);
        }

        .collage-item img {
            width: 100%;
            height: 170px;
            object-fit: cover;
            display: block;
            transition: transform 0.5s ease;
        }

        .collage-item:hover img {
            transform: scale(1.05);
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        /* ============================================
        ICONOS FLOTANTES DECORATIVOS
        ============================================ */
        .floating-icons {
            position: absolute;
            inset: 0;
            z-index: 1;
            pointer-events: none;
            overflow: hidden;
        }

        .float-icon {
            position: absolute;
            font-size: 32px;
            color: var(--text-muted);
            opacity: 0.08;
            animation: floatIcon 8s ease-in-out infinite;
        }

        /* ============================================
        SECCIÓN HEADER
        ============================================ */
        .section-header {
            text-align: center;
            max-width: 700px;
            margin: 0 auto 48px;
        }

        .section-badge {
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
            margin-bottom: 16px;
            transition: all 0.3s ease;
        }

        .section-badge:hover {
            background: rgba(166, 166, 166, 0.12);
            transform: scale(1.02);
        }

        .section-header h2 {
            font-size: 38px;
            font-weight: 800;
            font-family: 'Montserrat', sans-serif;
            color: var(--text-main);
            letter-spacing: -1px;
            margin-bottom: 12px;
        }

        .section-highlight {
            background: linear-gradient(135deg, var(--text-main), var(--primary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .section-header p {
            color: var(--text-muted);
            font-size: 16px;
            line-height: 1.7;
        }

        /* ============================================
        INFORMACIÓN DEL PROYECTO
        ============================================ */
        .project-overview-section {
            padding: 80px 5% 0;
            max-width: 1200px;
            margin: 0 auto;
        }

        .project-overview-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 24px;
            margin-top: 40px;
        }

        .project-overview-card {
            background: rgba(26, 26, 26, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 24px;
            padding: 28px 22px;
            text-align: left;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.18);
            transition: transform 0.3s ease, border-color 0.3s ease;
        }

        .project-overview-card:hover {
            transform: translateY(-6px);
            border-color: rgba(255, 255, 255, 0.12);
        }

        .project-overview-icon {
            width: 62px;
            height: 62px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, rgba(255,255,255,0.08), rgba(166,166,166,0.14));
            color: var(--text-main);
            font-size: 28px;
            margin-bottom: 18px;
        }

        .project-overview-card h3 {
            margin: 0 0 12px;
            font-size: 22px;
            font-weight: 700;
            color: var(--text-main);
        }

        .project-overview-card p {
            margin: 0;
            color: var(--text-muted);
            line-height: 1.7;
        }

        /* ============================================
        COMPARACIÓN MODERNA
        ============================================ */
        .comparison-modern {
            padding: 80px 5%;
            max-width: 1000px;
            margin: 0 auto;
        }

        .comparison-table-wrapper {
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .comparison-table-wrapper:hover {
            transform: translateY(-2px);
        }

        .table-scroll {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            padding: 0 0 4px 0;
        }

        .table-scroll::-webkit-scrollbar {
            height: 6px;
        }

        .table-scroll::-webkit-scrollbar-track {
            background: var(--bg-base);
            border-radius: 4px;
        }

        .table-scroll::-webkit-scrollbar-thumb {
            background: var(--border-color);
            border-radius: 4px;
            transition: background 0.3s ease;
        }

        .table-scroll::-webkit-scrollbar-thumb:hover {
            background: var(--text-muted);
        }

        .comparison-table-modern {
            width: 100%;
            border-collapse: collapse;
            min-width: 500px;
        }

        .comparison-table-modern thead {
            background: var(--bg-base);
            border-bottom: 1px solid var(--border-color);
        }

        .comparison-table-modern th {
            padding: 18px 20px;
            text-align: center;
            font-size: 13px;
            color: var(--text-muted);
            white-space: nowrap;
            transition: all 0.3s ease;
        }

        .comparison-table-modern th:first-child {
            text-align: left;
            color: var(--text-main);
            font-weight: 600;
            white-space: nowrap;
        }

        .plan-th-name {
            display: block;
            font-weight: 700;
            color: var(--text-main);
            font-size: 15px;
            font-family: 'Montserrat', sans-serif;
        }

        .plan-th-badge {
            display: inline-block;
            padding: 2px 12px;
            border-radius: 100px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            margin-top: 4px;
        }

        .plan-th-badge.free {
            background: rgba(96, 165, 250, 0.15);
            color: #60a5fa;
            border: 1px solid rgba(96, 165, 250, 0.2);
        }

        .plan-th-badge.paid {
            background: rgba(52, 211, 153, 0.15);
            color: #34d399;
            border: 1px solid rgba(52, 211, 153, 0.2);
        }

        .comparison-table-modern td {
            padding: 14px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.04);
            color: var(--text-muted);
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .comparison-table-modern tbody tr {
            transition: all 0.3s ease;
        }

        .comparison-table-modern tbody tr:hover {
            background: rgba(255, 255, 255, 0.02);
        }

        .comparison-table-modern td:first-child {
            text-align: left;
            font-weight: 500;
            color: var(--text-main);
            white-space: nowrap;
        }

        .comparison-table-modern td:first-child i {
            margin-right: 10px;
            color: var(--primary);
            transition: transform 0.3s ease;
        }

        .comparison-table-modern tbody tr:hover td:first-child i {
            transform: scale(1.1);
        }

        .comparison-table-modern tbody tr:last-child td {
            border-bottom: none;
        }

        .feature-unlimited-modern {
            color: #34d399;
            font-weight: 600;
        }

        .feature-unlimited-modern i {
            font-size: 14px;
        }

        .scroll-indicator {
            display: none;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 16px;
            background: rgba(166, 166, 166, 0.05);
            border-top: 1px solid var(--border-color);
            font-size: 13px;
            color: var(--text-muted);
            animation: pulse-scroll 2s ease-in-out infinite;
        }

        .scroll-indicator i {
            font-size: 18px;
            color: var(--primary);
        }

        @keyframes pulse-scroll {
            0%, 100% { opacity: 0.6; }
            50% { opacity: 1; }
        }

        /* ============================================
        PLANES MODERNOS CON MICRO-INTERACCIONES
        ============================================ */
        .plans-modern {
            padding: 80px 5% 60px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .plans-modern-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 28px;
            margin-top: 16px;
        }

        .plan-modern-card {
            position: relative;
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            padding: 32px 28px;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            display: flex;
            flex-direction: column;
        }

        .plan-modern-card:hover {
            transform: translateY(-10px) scale(1.01);
            border-color: var(--text-muted);
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.5);
        }

        .plan-popular {
            border-color: var(--primary);
            background: linear-gradient(145deg, #1A1A1A, var(--bg-card));
        }

        .plan-popular:hover {
            border-color: var(--text-main);
            box-shadow: 0 30px 80px rgba(242, 242, 242, 0.08);
        }

        .plan-popular-badge {
            position: absolute;
            top: -12px;
            left: 50%;
            transform: translateX(-50%);
            padding: 4px 20px;
            background: var(--text-main);
            color: var(--bg-base);
            border-radius: 100px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }

        .plan-popular-badge:hover {
            transform: translateX(-50%) scale(1.05);
        }

        .plan-modern-header {
            text-align: center;
            margin-bottom: 24px;
        }

        .plan-modern-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: rgba(166, 166, 166, 0.08);
            border: 1px solid rgba(166, 166, 166, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            font-size: 24px;
            color: var(--primary);
            transition: all 0.3s ease;
        }

        .plan-modern-card:hover .plan-modern-icon {
            transform: scale(1.05) rotate(-5deg);
            border-color: var(--text-muted);
        }

        .plan-popular .plan-modern-icon {
            background: rgba(242, 242, 242, 0.08);
            border-color: rgba(242, 242, 242, 0.15);
        }

        .plan-modern-name {
            font-size: 22px;
            font-weight: 800;
            font-family: 'Montserrat', sans-serif;
            color: var(--text-main);
            margin-bottom: 4px;
        }

        .plan-modern-desc {
            font-size: 14px;
            color: var(--text-muted);
        }

        .plan-modern-price {
            text-align: center;
            padding: 16px 0;
            border-top: 1px solid var(--border-color);
            border-bottom: 1px solid var(--border-color);
            margin-bottom: 20px;
        }

        .plan-price-free-modern {
            font-size: 28px;
            font-weight: 800;
            color: #60a5fa;
            font-family: 'Montserrat', sans-serif;
        }

        .plan-price-amount-modern {
            font-size: 32px;
            font-weight: 800;
            color: var(--text-main);
            font-family: 'Montserrat', sans-serif;
            transition: all 0.3s ease;
        }

        .plan-modern-card:hover .plan-price-amount-modern {
            transform: scale(1.02);
        }

        .plan-price-period {
            font-size: 14px;
            color: var(--text-muted);
        }

        .plan-modern-features {
            list-style: none;
            padding: 0;
            margin: 0 0 24px;
            flex: 1;
        }

        .plan-modern-features li {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 0;
            font-size: 14px;
            color: var(--text-muted);
            border-bottom: 1px solid rgba(255, 255, 255, 0.03);
            transition: all 0.3s ease;
        }

        .plan-modern-card:hover .plan-modern-features li {
            transform: translateX(4px);
        }

        .plan-modern-features li:last-child {
            border-bottom: none;
        }

        .plan-modern-features li i {
            color: #34d399;
            font-size: 18px;
            flex-shrink: 0;
            transition: all 0.3s ease;
        }

        .plan-modern-card:hover .plan-modern-features li i {
            transform: scale(1.1);
        }

        .plan-modern-features li strong {
            color: var(--text-main);
        }

        .plan-modern-action {
            margin-top: auto;
        }

        .btn-plan-primary {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 14px 24px;
            background: var(--primary);
            color: var(--bg-base);
            border-radius: 12px;
            font-weight: 700;
            font-size: 15px;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            width: 100%;
            border: none;
            cursor: pointer;
        }

        .btn-plan-primary:hover {
            background: var(--text-main);
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 8px 30px rgba(242, 242, 242, 0.1);
        }

        .btn-plan-primary i {
            transition: transform 0.3s ease;
        }

        .btn-plan-primary:hover i {
            transform: translateX(3px);
        }

        .btn-plan-free {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 14px 24px;
            background: transparent;
            color: var(--text-main);
            border: 1.5px solid var(--border-color);
            border-radius: 12px;
            font-weight: 700;
            font-size: 15px;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            width: 100%;
        }

        .btn-plan-free:hover {
            border-color: var(--text-main);
            background: rgba(255, 255, 255, 0.03);
            transform: translateY(-2px) scale(1.02);
        }

        /* ============================================
        BENEFICIOS CON HOVER EFFECTS
        ============================================ */
        .benefits-section {
            padding: 80px 5%;
            max-width: 1200px;
            margin: 0 auto;
        }

        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 24px;
        }

        .benefit-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 32px 24px;
            text-align: center;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            overflow: hidden;
        }

        .benefit-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at center, rgba(166, 166, 166, 0.03) 0%, transparent 70%);
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .benefit-card:hover::before {
            opacity: 1;
        }

        .benefit-card:hover {
            transform: translateY(-8px) scale(1.01);
            border-color: var(--text-muted);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .benefit-icon {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: rgba(166, 166, 166, 0.06);
            border: 1px solid rgba(166, 166, 166, 0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            font-size: 24px;
            color: var(--primary);
            transition: all 0.3s ease;
        }

        .benefit-card:hover .benefit-icon {
            transform: scale(1.05) rotate(-5deg);
            border-color: var(--text-main);
            box-shadow: 0 0 30px rgba(166, 166, 166, 0.05);
        }

        .benefit-card h3 {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 8px;
            font-family: 'Montserrat', sans-serif;
        }

        .benefit-card p {
            font-size: 14px;
            color: var(--text-muted);
            line-height: 1.6;
        }

        /* ============================================
        CTA FINAL CON EFECTO
        ============================================ */
        .cta-section {
            padding: 80px 5%;
            max-width: 900px;
            margin: 0 auto;
        }

        .cta-content {
            border-radius: 24px;
            padding: 60px 48px;
            text-align: center;
            position: relative;
            overflow: hidden;
            transition: all 0.4s ease;
        }

        .cta-content:hover {
            transform: translateY(-4px);
        }

        .cta-glow {
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse at center, rgba(166, 166, 166, 0.05) 0%, transparent 70%);
            pointer-events: none;
        }

        .cta-content h2 {
            font-size: 36px;
            font-weight: 800;
            font-family: 'Montserrat', sans-serif;
            color: var(--text-main);
            margin-bottom: 12px;
            position: relative;
        }

        .cta-highlight {
            background: linear-gradient(135deg, var(--text-main), var(--primary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .cta-content p {
            font-size: 16px;
            color: var(--text-muted);
            margin-bottom: 32px;
            position: relative;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }

        .btn-cta-primary {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 16px 44px;
            background: var(--text-main);
            color: var(--bg-base);
            border-radius: 50px;
            font-weight: 700;
            font-size: 16px;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
        }

        .btn-cta-primary:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 12px 40px rgba(242, 242, 242, 0.12);
        }

        .btn-cta-primary i {
            transition: transform 0.3s ease;
        }

        .btn-cta-primary:hover i {
            transform: translateX(3px);
        }

        .cta-legal {
            display: block;
            margin-top: 12px;
            font-size: 13px;
            color: var(--text-muted);
            opacity: 0.6;
            position: relative;
        }

        .plans-empty {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-muted);
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 16px;
        }

        .plans-empty i {
            font-size: 48px;
            opacity: 0.3;
            display: block;
            margin-bottom: 16px;
        }

        /* ============================================
        RESPONSIVE
        ============================================ */
        @media (max-width: 1024px) {
            .hero-modern-title { font-size: 44px; }
            .hero-collage-modern { 
                grid-template-columns: repeat(3, 130px);
                gap: 10px;
                right: -8%;
                opacity: 0.6;
            }
            .collage-item img { height: 130px; }
            .plans-modern-grid { grid-template-columns: 1fr 1fr; }
            .float-icon { display: none; }
        }

        @media (max-width: 768px) {
            .hero-modern { 
                padding: 80px 5% 40px; 
                min-height: auto;
                flex-direction: column;
            }
            .hero-modern-content { max-width: 100%; text-align: center; }
            .hero-modern-title { font-size: 32px; }
            .hero-modern-desc { max-width: 100%; font-size: 16px; }
            .hero-modern-actions { justify-content: center; flex-direction: column; align-items: center; }
            .btn-hero-large { width: 100%; justify-content: center; }
            .hero-modern-stats { justify-content: center; flex-wrap: wrap; gap: 12px; }
            .hero-stat-divider { display: none; }
            
            .hero-collage-modern { 
                position: relative;
                right: auto;
                top: auto;
                transform: none;
                margin-top: 40px;
                grid-template-columns: repeat(3, 100px);
                gap: 8px;
                opacity: 0.5;
                justify-content: center;
            }
            .collage-item img { height: 100px; }
            
            .section-header h2 { font-size: 28px; }
            .comparison-modern { padding: 40px 4%; }
            .comparison-table-modern { font-size: 12px; min-width: 400px; }
            .comparison-table-modern th, .comparison-table-modern td { padding: 10px 14px; }
            .plans-modern { padding: 40px 4%; }
            .plans-modern-grid { grid-template-columns: 1fr; max-width: 400px; margin: 0 auto; }
            .plan-modern-card { padding: 24px 20px; }
            .cta-content { padding: 40px 24px; }
            .cta-content h2 { font-size: 28px; }
            .benefits-grid { grid-template-columns: 1fr 1fr; }
            .scroll-indicator { display: flex; }
            .floating-icons { display: none; }
        }

        @media (max-width: 480px) {
            .hero-modern-title { font-size: 26px; }
            .hero-modern-desc { font-size: 14px; }
            
            .hero-collage-modern { 
                grid-template-columns: repeat(3, 75px);
                gap: 6px;
            }
            .collage-item img { height: 75px; }
            
            .comparison-table-modern { font-size: 11px; min-width: 320px; }
            .comparison-table-modern th, .comparison-table-modern td { padding: 8px 10px; }
            .plan-modern-price-amount { font-size: 26px; }
            .benefits-grid { grid-template-columns: 1fr; }
            .btn-cta-primary { width: 100%; justify-content: center; }
            .plan-modern-card { padding: 20px 16px; }
        }
    </style>

    {{-- ============================================
    SCRIPT PARA ANIMACIONES AL SCROLL Y CONTADORES
    ============================================ --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // ============================================
            // 1. ANIMACIONES AL SCROLL (Intersection Observer)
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
                rootMargin: '0px 0px -50px 0px'
            });

            animateElements.forEach(el => observer.observe(el));

            // ============================================
            // 2. CONTADORES ANIMADOS
            // ============================================
            const statNumbers = document.querySelectorAll('.hero-stat-number');
            
            const counterObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const el = entry.target;
                        const target = parseInt(el.dataset.count);
                        const duration = 2000;
                        const startTime = performance.now();
                        
                        function updateCounter(currentTime) {
                            const elapsed = currentTime - startTime;
                            const progress = Math.min(elapsed / duration, 1);
                            // Easing cubic-bezier(0.16, 1, 0.3, 1)
                            const ease = 1 - Math.pow(1 - progress, 3);
                            const current = Math.round(ease * target);
                            
                            if (target === 100) {
                                el.textContent = current + '%';
                            } else if (target === 24) {
                                el.textContent = current;
                            } else {
                                el.textContent = current;
                            }
                            
                            if (progress < 1) {
                                requestAnimationFrame(updateCounter);
                            } else {
                                if (target === 100) {
                                    el.textContent = '100%';
                                } else if (target === 24) {
                                    el.textContent = '24';
                                } else {
                                    el.textContent = target;
                                }
                            }
                        }
                        
                        requestAnimationFrame(updateCounter);
                        counterObserver.unobserve(el);
                    }
                });
            }, { threshold: 0.5 });

            statNumbers.forEach(el => counterObserver.observe(el));

            // ============================================
            // 3. HOVER EFECTO EN IMÁGENES DEL COLLAGE
            // ============================================
            const collageItems = document.querySelectorAll('.collage-item');
            
            collageItems.forEach(item => {
                item.addEventListener('mouseenter', function() {
                    this.style.zIndex = '10';
                });
                
                item.addEventListener('mouseleave', function() {
                    this.style.zIndex = '1';
                });
            });
        });
    </script>
@endsection