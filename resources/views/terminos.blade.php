@extends('layouts.base')
@section('title', 'Términos de Servicio | EtnoVox')
@section('contenido')

{{-- ============================================
HERO TÉRMINOS DE SERVICIO
============================================ --}}
<section class="terms-hero">
    <div class="terms-hero-bg">
        <div class="terms-hero-gradient"></div>
        <div class="terms-hero-pattern"></div>
        <div class="terms-glow-orb orb-1"></div>
        <div class="terms-glow-orb orb-2"></div>
    </div>

    <div class="terms-hero-content">
        <div class="terms-hero-badge animate-on-scroll">
            <i class="bi bi-file-earmark-text-fill"></i>
            <span>Términos de Servicio</span>
        </div>

        <h1 class="terms-hero-title animate-on-scroll" style="animation-delay: 0.1s;">
            Nuestros <span class="terms-highlight">términos y condiciones</span>
        </h1>

        <p class="terms-hero-desc animate-on-scroll" style="animation-delay: 0.2s;">
            Conoce las reglas que rigen el uso de nuestra plataforma.
        </p>

        <div class="terms-hero-date animate-on-scroll" style="animation-delay: 0.3s;">
            <i class="bi bi-calendar3"></i>
            <span>Última actualización: {{ date('d/m/Y') }}</span>
        </div>
    </div>
</section>

{{-- ============================================
CONTENIDO TÉRMINOS
============================================ --}}
<section class="terms-content">
    <div class="terms-container">

        {{-- Tarjeta 1: Aceptación de los términos --}}
        <div class="terms-card animate-on-scroll" style="animation-delay: 0.05s;">
            <div class="terms-card-number">01</div>
            <div class="terms-card-content">
                <h2>Aceptación de los términos</h2>
                <p>
                    Al registrarse, acceder o utilizar la plataforma web de EtnoVox,
                    el usuario acepta quedar vinculado por los presentes
                    Términos y Condiciones. Si no está de acuerdo con alguna de las
                    cláusulas, deberá abstenerse de crear una cuenta o adquirir
                    suscripciones.
                </p>
            </div>
        </div>

        {{-- Tarjeta 2: Descripción del servicio --}}
        <div class="terms-card animate-on-scroll" style="animation-delay: 0.1s;">
            <div class="terms-card-number">02</div>
            <div class="terms-card-content">
                <h2>Descripción del servicio y registro de cuentas</h2>
                <p>
                    La plataforma web de EtnoVox permite crear una cuenta personal,
                    administrar el perfil del usuario y contratar planes de
                    suscripción para ampliar el límite de traducciones de voz y
                    texto dentro de la aplicación móvil.
                </p>
                <p>
                    El usuario se compromete a proporcionar información verdadera,
                    completa y actualizada durante el proceso de registro.
                </p>
            </div>
        </div>

        {{-- Tarjeta 3: Planes de suscripción y pagos --}}
        <div class="terms-card animate-on-scroll" style="animation-delay: 0.15s;">
            <div class="terms-card-number">03</div>
            <div class="terms-card-content">
                <h2>Planes de suscripción y pagos</h2>
                <ul>
                    <li><i class="bi bi-check-circle-fill"></i> Los precios se muestran en moneda nacional (MXN)</li>
                    <li><i class="bi bi-check-circle-fill"></i> Las renovaciones son manuales, el usuario deberá realizar nuevamente el pago al finalizar su periodo activo</li>
                    <li><i class="bi bi-check-circle-fill"></i> Todos los pagos son procesados exclusivamente mediante PayPal</li>
                    <li><i class="bi bi-check-circle-fill"></i> EtnoVox no almacena información bancaria ni datos de tarjetas</li>
                </ul>
                <div class="terms-badge">
                    <i class="bi bi-shield-check"></i>
                    <span>Pagos seguros con PayPal</span>
                </div>
            </div>
        </div>

        {{-- Tarjeta 4: Cancelación y vencimiento --}}
        <div class="terms-card animate-on-scroll" style="animation-delay: 0.2s;">
            <div class="terms-card-number">04</div>
            <div class="terms-card-content">
                <h2>Cancelación y vencimiento</h2>
                <p>
                    El usuario podrá cancelar su suscripción desde el apartado
                    <strong>Administrar suscripción</strong> dentro de su cuenta.
                </p>
                <p>
                    Cuando la suscripción finalice o no sea renovada,
                    las funciones premium dejarán de estar disponibles sin
                    penalizaciones adicionales.
                </p>
            </div>
        </div>

        {{-- Tarjeta 5: Limitación de responsabilidad --}}
        <div class="terms-card animate-on-scroll" style="animation-delay: 0.25s;">
            <div class="terms-card-number">05</div>
            <div class="terms-card-content">
                <h2>Limitación de responsabilidad</h2>
                <p>
                    EtnoVox utiliza tecnologías de inteligencia artificial para
                    facilitar la comunicación entre el español y lenguas indígenas.
                </p>
                <p>
                    Las traducciones deben utilizarse como una herramienta de apoyo
                    y siempre deberán ser verificadas por el usuario cuando se
                    empleen en situaciones críticas.
                </p>
            </div>
        </div>

        {{-- Tarjeta 6: Propiedad intelectual --}}
        <div class="terms-card animate-on-scroll" style="animation-delay: 0.3s;">
            <div class="terms-card-number">06</div>
            <div class="terms-card-content">
                <h2>Propiedad intelectual</h2>
                <p>
                    El código fuente, diseño, logotipos, bases de datos y demás
                    elementos que conforman EtnoVox son propiedad exclusiva del
                    equipo desarrollador y se encuentran protegidos por la legislación
                    aplicable.
                </p>
            </div>
        </div>

        {{-- Resumen rápido --}}
        <div class="terms-summary animate-on-scroll glass-effect" style="animation-delay: 0.35s;">
            <div class="terms-summary-item">
                <i class="bi bi-check-circle"></i>
                <span>Aceptación de términos</span>
            </div>
            <div class="terms-summary-divider"></div>
            <div class="terms-summary-item">
                <i class="bi bi-credit-card"></i>
                <span>Pagos vía PayPal</span>
            </div>
            <div class="terms-summary-divider"></div>
            <div class="terms-summary-item">
                <i class="bi bi-shield-check"></i>
                <span>Privacidad garantizada</span>
            </div>
            <div class="terms-summary-divider"></div>
            <div class="terms-summary-item">
                <i class="bi bi-file-text"></i>
                <span>Propiedad intelectual</span>
            </div>
        </div>
    </div>
</section>

{{-- ============================================
SECCIÓN: CTA
============================================ --}}
<section class="terms-cta-section">
    <div class="terms-cta-card animate-on-scroll glass-effect">
        <div class="terms-cta-glow"></div>
        <div class="terms-cta-icon">
            <i class="bi bi-question-circle"></i>
        </div>
        <h2>¿Tienes <span class="terms-cta-highlight">preguntas sobre nuestros términos</span>?</h2>
        <p>Estamos aquí para ayudarte. Contáctanos si necesitas más información.</p>
        <div class="terms-cta-buttons">
            <a href="mailto:etnovox1@gmail.com" class="terms-cta-btn">
                <i class="bi bi-envelope"></i>
                etnovox1@gmail.com
            </a>
            <a href="{{ route('privacidad') }}" class="terms-cta-btn-outline">
                <i class="bi bi-shield-lock"></i>
                Aviso de Privacidad
            </a>
        </div>
    </div>
</section>

{{-- ============================================
ESTILOS EXCLUSIVOS
============================================ --}}
<style>
    /* ============================================
    HERO TÉRMINOS
    ============================================ */
    .terms-hero {
        position: relative;
        padding: 100px 5% 80px;
        min-height: 50vh;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background: var(--bg-base);
        text-align: center;
    }

    .terms-hero-bg {
        position: absolute;
        inset: 0;
        z-index: 0;
    }

    .terms-hero-gradient {
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse at 30% 50%, rgba(166, 166, 166, 0.06) 0%, transparent 60%);
    }

    .terms-hero-pattern {
        position: absolute;
        inset: 0;
        background-image:
            radial-gradient(circle at 20% 30%, rgba(166, 166, 166, 0.03) 0%, transparent 50%),
            radial-gradient(circle at 80% 70%, rgba(166, 166, 166, 0.02) 0%, transparent 50%);
    }

    .terms-glow-orb {
        position: absolute;
        border-radius: 50%;
        filter: blur(80px);
        opacity: 0.12;
        animation: pulseGlowTerms 4s ease-in-out infinite;
    }

    .terms-glow-orb.orb-1 {
        width: 350px;
        height: 350px;
        background: rgba(166, 166, 166, 0.12);
        top: -80px;
        right: 10%;
    }

    .terms-glow-orb.orb-2 {
        width: 250px;
        height: 250px;
        background: rgba(242, 242, 242, 0.06);
        bottom: -50px;
        left: 20%;
        animation-delay: 1.5s;
    }

    @keyframes pulseGlowTerms {

        0%,
        100% {
            opacity: 0.12;
            transform: scale(1);
        }

        50% {
            opacity: 0.22;
            transform: scale(1.05);
        }
    }

    .terms-hero-content {
        position: relative;
        z-index: 2;
        max-width: 700px;
    }

    .terms-hero-badge {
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

    .terms-hero-badge i {
        font-size: 16px;
        color: var(--primary);
    }

    .terms-hero-title {
        font-size: 48px;
        font-weight: 900;
        font-family: 'Montserrat', sans-serif;
        color: var(--text-main);
        letter-spacing: -1.5px;
        line-height: 1.08;
        margin-bottom: 16px;
    }

    .terms-highlight {
        background: linear-gradient(135deg, var(--text-main), var(--primary));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .terms-hero-desc {
        font-size: 18px;
        color: var(--text-muted);
        line-height: 1.7;
        margin-bottom: 24px;
    }

    .terms-hero-date {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 18px;
        background: rgba(166, 166, 166, 0.04);
        border: 1px solid rgba(166, 166, 166, 0.06);
        border-radius: 100px;
        font-size: 13px;
        color: var(--text-muted);
    }

    .terms-hero-date i {
        font-size: 14px;
        color: var(--primary);
    }

    /* ============================================
    CONTENIDO TÉRMINOS
    ============================================ */
    .terms-content {
        padding: 60px 5% 80px;
        max-width: 900px;
        margin: 0 auto;
    }

    .terms-container {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .terms-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 28px 32px;
        display: flex;
        gap: 24px;
        transition: all 0.3s ease;
        position: relative;
    }

    .terms-card:hover {
        border-color: var(--text-muted);
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
    }

    .terms-card-number {
        font-size: 36px;
        font-weight: 900;
        font-family: 'Montserrat', sans-serif;
        color: var(--primary);
        opacity: 0.15;
        flex-shrink: 0;
        line-height: 1;
        min-width: 48px;
        transition: all 0.3s ease;
    }

    .terms-card:hover .terms-card-number {
        opacity: 0.3;
        transform: scale(1.05);
    }

    .terms-card-content {
        flex: 1;
    }

    .terms-card-content h2 {
        font-size: 20px;
        font-weight: 700;
        font-family: 'Montserrat', sans-serif;
        color: var(--text-main);
        margin-bottom: 10px;
    }

    .terms-card-content p {
        color: var(--text-muted);
        font-size: 15px;
        line-height: 1.7;
        margin-bottom: 12px;
    }

    .terms-card-content p:last-child {
        margin-bottom: 0;
    }

    .terms-card-content p strong {
        color: var(--text-main);
    }

    .terms-card-content ul {
        list-style: none;
        padding: 0;
        margin: 0 0 12px 0;
    }

    .terms-card-content ul li {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 4px 0;
        font-size: 14px;
        color: var(--text-muted);
        line-height: 1.5;
    }

    .terms-card-content ul li i {
        font-size: 16px;
        color: #34d399;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .terms-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 16px;
        background: rgba(52, 211, 153, 0.08);
        border: 1px solid rgba(52, 211, 153, 0.12);
        border-radius: 100px;
        font-size: 13px;
        color: #34d399;
        font-weight: 500;
        margin-top: 4px;
    }

    .terms-badge i {
        font-size: 14px;
    }

    /* ============================================
    RESUMEN RÁPIDO
    ============================================ */
    .terms-summary {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 20px 32px;
        display: flex;
        justify-content: space-around;
        align-items: center;
        gap: 16px;
        transition: all 0.3s ease;
        flex-wrap: wrap;
        margin-top: 4px;
    }

    .terms-summary:hover {
        border-color: var(--text-muted);
        transform: translateY(-2px);
    }

    .terms-summary-item {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 14px;
        font-weight: 500;
        color: var(--text-muted);
    }

    .terms-summary-item i {
        font-size: 18px;
        color: var(--primary);
    }

    .terms-summary-divider {
        width: 1px;
        height: 28px;
        background: var(--border-color);
        opacity: 0.3;
    }

    /* ============================================
    SECCIÓN CTA
    ============================================ */
    .terms-cta-section {
        padding: 40px 5% 80px;
        max-width: 800px;
        margin: 0 auto;
    }

    .terms-cta-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 24px;
        padding: 48px 40px;
        text-align: center;
        position: relative;
        overflow: hidden;
        transition: all 0.4s ease;
    }

    .terms-cta-card:hover {
        transform: translateY(-4px);
        border-color: var(--text-muted);
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    }

    .terms-cta-glow {
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse at center, rgba(166, 166, 166, 0.03) 0%, transparent 70%);
        pointer-events: none;
    }

    .terms-cta-icon {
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

    .terms-cta-card h2 {
        font-size: 28px;
        font-weight: 800;
        font-family: 'Montserrat', sans-serif;
        color: var(--text-main);
        margin-bottom: 8px;
        position: relative;
    }

    .terms-cta-highlight {
        background: linear-gradient(135deg, var(--text-main), var(--primary));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .terms-cta-card p {
        color: var(--text-muted);
        font-size: 16px;
        margin-bottom: 24px;
        position: relative;
    }

    .terms-cta-buttons {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 12px;
        position: relative;
    }

    .terms-cta-btn {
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

    .terms-cta-btn:hover {
        background: var(--text-main);
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(242, 242, 242, 0.1);
    }

    .terms-cta-btn-outline {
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

    .terms-cta-btn-outline:hover {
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
        .terms-hero {
            padding: 80px 5% 60px;
            min-height: auto;
        }

        .terms-hero-title {
            font-size: 32px;
        }

        .terms-hero-desc {
            font-size: 15px;
        }

        .terms-content {
            padding: 40px 4% 60px;
        }

        .terms-card {
            flex-direction: column;
            padding: 20px;
            gap: 12px;
        }

        .terms-card-number {
            font-size: 28px;
            min-width: auto;
        }

        .terms-card-content h2 {
            font-size: 18px;
        }

        .terms-card-content p {
            font-size: 14px;
        }

        .terms-card-content ul li {
            font-size: 13px;
        }

        .terms-summary {
            flex-direction: column;
            padding: 20px;
            gap: 12px;
        }

        .terms-summary-divider {
            width: 80%;
            height: 1px;
        }

        .terms-cta-card {
            padding: 32px 20px;
        }

        .terms-cta-card h2 {
            font-size: 24px;
        }

        .terms-cta-buttons {
            flex-direction: column;
        }

        .terms-cta-btn,
        .terms-cta-btn-outline {
            width: 100%;
            justify-content: center;
        }

        .terms-glow-orb.orb-1 {
            width: 200px;
            height: 200px;
        }

        .terms-glow-orb.orb-2 {
            width: 150px;
            height: 150px;
        }

        .terms-hero-date {
            font-size: 12px;
        }
    }

    @media (max-width: 480px) {
        .terms-hero-title {
            font-size: 26px;
        }

        .terms-hero-badge {
            font-size: 11px;
            padding: 6px 14px;
        }

        .terms-card {
            padding: 16px;
        }

        .terms-card-number {
            font-size: 22px;
        }

        .terms-card-content h2 {
            font-size: 16px;
        }

        .terms-badge {
            font-size: 12px;
            padding: 4px 12px;
        }

        .terms-badge i {
            font-size: 12px;
        }

        .terms-summary-item {
            font-size: 13px;
        }

        .terms-cta-btn {
            font-size: 14px;
            padding: 10px 20px;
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

    });
</script>

@endsection