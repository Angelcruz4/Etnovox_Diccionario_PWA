@extends('layouts.base')
@section('title', 'Aviso de Privacidad | EtnoVox')
@section('contenido')

{{-- ============================================
HERO AVISO DE PRIVACIDAD
============================================ --}}
<section class="privacy-hero">
    <div class="privacy-hero-bg">
        <div class="privacy-hero-gradient"></div>
        <div class="privacy-hero-pattern"></div>
        <div class="privacy-glow-orb orb-1"></div>
        <div class="privacy-glow-orb orb-2"></div>
    </div>

    <div class="privacy-hero-content">
        <div class="privacy-hero-badge animate-on-scroll">
            <i class="bi bi-shield-lock-fill"></i>
            <span>Aviso de Privacidad</span>
        </div>

        <h1 class="privacy-hero-title animate-on-scroll" style="animation-delay: 0.1s;">
            Tu <span class="privacy-highlight">privacidad</span> es nuestra prioridad
        </h1>

        <p class="privacy-hero-desc animate-on-scroll" style="animation-delay: 0.2s;">
            Conoce cómo protegemos y manejamos tu información personal.
        </p>

        <div class="privacy-hero-date animate-on-scroll" style="animation-delay: 0.3s;">
            <i class="bi bi-calendar3"></i>
            <span>Última actualización: 04/08/2026</span>
        </div>
    </div>
</section>

{{-- ============================================
CONTENIDO PRIVACIDAD
============================================ --}}
<section class="privacy-content">
    <div class="privacy-container">
        {{-- Tarjeta 1: Datos recopilados --}}
        <div class="privacy-card animate-on-scroll" style="animation-delay: 0.05s;">
            <div class="privacy-card-icon">
                <i class="bi bi-database"></i>
            </div>
            <div class="privacy-card-content">
                <h2>Datos personales recopilados</h2>
                <p>
                    Para brindar nuestros servicios, EtnoVox recopila únicamente la
                    información necesaria para el funcionamiento de la plataforma:
                </p>
                <ul>
                    <li><i class="bi bi-check-circle-fill"></i> Nombre completo</li>
                    <li><i class="bi bi-check-circle-fill"></i> Correo electrónico</li>
                    <li><i class="bi bi-check-circle-fill"></i> Contraseña protegida mediante protocolos de encriptación</li>
                    <li><i class="bi bi-check-circle-fill"></i> Fotografía de perfil (cuando se inicia sesión con Google)</li>
                </ul>
            </div>
        </div>

        {{-- Tarjeta 2: Exclusión de datos financieros --}}
        <div class="privacy-card animate-on-scroll" style="animation-delay: 0.1s;">
            <div class="privacy-card-icon" style="background: rgba(52, 211, 153, 0.08); border-color: rgba(52, 211, 153, 0.15);">
                <i class="bi bi-credit-card" style="color: #34d399;"></i>
            </div>
            <div class="privacy-card-content">
                <h2>Exclusión de datos financieros</h2>
                <p>
                    EtnoVox <strong>no recopila, almacena ni procesa</strong> información bancaria,
                    tarjetas de crédito, débito o cualquier otro dato financiero.
                </p>
                <p>
                    Todos los pagos son gestionados directamente por la plataforma
                    <strong>PayPal</strong>, garantizando la máxima seguridad.
                </p>
                <div class="privacy-badge">
                    <i class="bi bi-shield-check"></i>
                    <span>Pagos seguros con PayPal</span>
                </div>
            </div>
        </div>

        {{-- Tarjeta 3: Finalidad del tratamiento --}}
        <div class="privacy-card animate-on-scroll" style="animation-delay: 0.15s;">
            <div class="privacy-card-icon" style="background: rgba(96, 165, 250, 0.08); border-color: rgba(96, 165, 250, 0.15);">
                <i class="bi bi-bullseye" style="color: #60a5fa;"></i>
            </div>
            <div class="privacy-card-content">
                <h2>Finalidad del tratamiento de datos</h2>
                <p>Los datos recopilados se utilizan exclusivamente para:</p>
                <ul>
                    <li><i class="bi bi-check-circle-fill"></i> Crear y administrar la cuenta del usuario</li>
                    <li><i class="bi bi-check-circle-fill"></i> Validar el estado de la suscripción</li>
                    <li><i class="bi bi-check-circle-fill"></i> Permitir la administración del plan contratado</li>
                    <li><i class="bi bi-check-circle-fill"></i> Sincronizar la licencia con la aplicación móvil</li>
                </ul>
            </div>
        </div>

        {{-- Tarjeta 4: Transferencia de datos --}}
        <div class="privacy-card animate-on-scroll" style="animation-delay: 0.2s;">
            <div class="privacy-card-icon" style="background: rgba(251, 191, 36, 0.08); border-color: rgba(251, 191, 36, 0.15);">
                <i class="bi bi-arrows-expand" style="color: #fbbf24;"></i>
            </div>
            <div class="privacy-card-content">
                <h2>Transferencia de datos</h2>
                <p>
                    EtnoVox <strong>no comparte datos personales con terceros</strong> sin el
                    consentimiento del usuario, salvo cuando exista una obligación
                    legal o sea necesario validar transacciones realizadas mediante
                    PayPal.
                </p>
            </div>
        </div>

        {{-- Tarjeta 5: Derechos ARCO --}}
        <div class="privacy-card animate-on-scroll" style="animation-delay: 0.25s;">
            <div class="privacy-card-icon" style="background: rgba(248, 113, 113, 0.08); border-color: rgba(248, 113, 113, 0.15);">
                <i class="bi bi-person-check" style="color: #f87171;"></i>
            </div>
            <div class="privacy-card-content">
                <h2>Derechos ARCO</h2>
                <p>
                    El usuario podrá ejercer sus derechos de <strong>Acceso,
                    Rectificación, Cancelación u Oposición</strong> (ARCO), así como
                    solicitar la eliminación de su cuenta mediante los canales
                    oficiales de atención de EtnoVox.
                </p>
                <div class="privacy-badge privacy-badge-arco">
                    <i class="bi bi-check-circle"></i>
                    <span>Acceso · Rectificación · Cancelación · Oposición</span>
                </div>
            </div>
        </div>

        {{-- Resumen rápido --}}
        <div class="privacy-summary animate-on-scroll glass-effect" style="animation-delay: 0.3s;">
            <div class="privacy-summary-item">
                <i class="bi bi-shield-check"></i>
                <span>Tus datos están seguros</span>
            </div>
            <div class="privacy-summary-divider"></div>
            <div class="privacy-summary-item">
                <i class="bi bi-credit-card"></i>
                <span>No almacenamos información financiera</span>
            </div>
            <div class="privacy-summary-divider"></div>
            <div class="privacy-summary-item">
                <i class="bi bi-person-check"></i>
                <span>Derechos ARCO garantizados</span>
            </div>
        </div>
    </div>
</section>

{{-- ============================================
SECCIÓN: CTA
============================================ --}}
<section class="privacy-cta-section">
    <div class="privacy-cta-card animate-on-scroll glass-effect">
        <div class="privacy-cta-glow"></div>
        <div class="privacy-cta-icon">
            <i class="bi bi-question-circle"></i>
        </div>
        <h2>¿Tienes <span class="privacy-cta-highlight">dudas sobre tu privacidad</span>?</h2>
        <p>Estamos aquí para ayudarte. Contáctanos si necesitas más información.</p>
        <div class="privacy-cta-buttons">
            <a href="mailto:etnovox1@gmail.com" class="privacy-cta-btn">
                <i class="bi bi-envelope"></i>
                etnovox1@gmail.com
            </a>
            <a href="{{ route('terminos') }}" class="privacy-cta-btn-outline">
                <i class="bi bi-file-text"></i>
                Términos de Servicio
            </a>
        </div>
    </div>
</section>

{{-- ============================================
ESTILOS EXCLUSIVOS
============================================ --}}
<style>
    /* ============================================
    HERO PRIVACIDAD
    ============================================ */
    .privacy-hero {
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

    .privacy-hero-bg {
        position: absolute;
        inset: 0;
        z-index: 0;
    }

    .privacy-hero-gradient {
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse at 30% 50%, rgba(166, 166, 166, 0.06) 0%, transparent 60%);
    }

    .privacy-hero-pattern {
        position: absolute;
        inset: 0;
        background-image:
            radial-gradient(circle at 20% 30%, rgba(166, 166, 166, 0.03) 0%, transparent 50%),
            radial-gradient(circle at 80% 70%, rgba(166, 166, 166, 0.02) 0%, transparent 50%);
    }

    .privacy-glow-orb {
        position: absolute;
        border-radius: 50%;
        filter: blur(80px);
        opacity: 0.12;
        animation: pulseGlowPrivacy 4s ease-in-out infinite;
    }

    .privacy-glow-orb.orb-1 {
        width: 350px;
        height: 350px;
        background: rgba(166, 166, 166, 0.12);
        top: -80px;
        right: 10%;
    }

    .privacy-glow-orb.orb-2 {
        width: 250px;
        height: 250px;
        background: rgba(242, 242, 242, 0.06);
        bottom: -50px;
        left: 20%;
        animation-delay: 1.5s;
    }

    @keyframes pulseGlowPrivacy {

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

    .privacy-hero-content {
        position: relative;
        z-index: 2;
        max-width: 700px;
    }

    .privacy-hero-badge {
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

    .privacy-hero-badge i {
        font-size: 16px;
        color: var(--primary);
    }

    .privacy-hero-title {
        font-size: 48px;
        font-weight: 900;
        font-family: 'Montserrat', sans-serif;
        color: var(--text-main);
        letter-spacing: -1.5px;
        line-height: 1.08;
        margin-bottom: 16px;
    }

    .privacy-highlight {
        background: linear-gradient(135deg, var(--text-main), var(--primary));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .privacy-hero-desc {
        font-size: 18px;
        color: var(--text-muted);
        line-height: 1.7;
        margin-bottom: 24px;
    }

    .privacy-hero-date {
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

    .privacy-hero-date i {
        font-size: 14px;
        color: var(--primary);
    }

    /* ============================================
    CONTENIDO PRIVACIDAD
    ============================================ */
    .privacy-content {
        padding: 60px 5% 80px;
        max-width: 900px;
        margin: 0 auto;
    }

    .privacy-container {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    .privacy-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 28px 32px;
        display: flex;
        gap: 20px;
        transition: all 0.3s ease;
    }

    .privacy-card:hover {
        border-color: var(--text-muted);
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
    }

    .privacy-card-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: rgba(166, 166, 166, 0.06);
        border: 1px solid rgba(166, 166, 166, 0.08);
        flex-shrink: 0;
        font-size: 22px;
        color: var(--primary);
        transition: all 0.3s ease;
    }

    .privacy-card:hover .privacy-card-icon {
        transform: scale(1.05);
    }

    .privacy-card-content {
        flex: 1;
    }

    .privacy-card-content h2 {
        font-size: 20px;
        font-weight: 700;
        font-family: 'Montserrat', sans-serif;
        color: var(--text-main);
        margin-bottom: 10px;
    }

    .privacy-card-content p {
        color: var(--text-muted);
        font-size: 15px;
        line-height: 1.7;
        margin-bottom: 12px;
    }

    .privacy-card-content p strong {
        color: var(--text-main);
    }

    .privacy-card-content ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .privacy-card-content ul li {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 4px 0;
        font-size: 14px;
        color: var(--text-muted);
    }

    .privacy-card-content ul li i {
        font-size: 16px;
        color: #34d399;
        flex-shrink: 0;
    }

    .privacy-badge {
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
        margin-top: 8px;
    }

    .privacy-badge i {
        font-size: 14px;
    }

    .privacy-badge-arco {
        background: rgba(96, 165, 250, 0.08);
        border-color: rgba(96, 165, 250, 0.12);
        color: #60a5fa;
    }

    /* ============================================
    RESUMEN RÁPIDO
    ============================================ */
    .privacy-summary {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 24px 32px;
        display: flex;
        justify-content: space-around;
        align-items: center;
        gap: 16px;
        transition: all 0.3s ease;
        flex-wrap: wrap;
    }

    .privacy-summary:hover {
        border-color: var(--text-muted);
        transform: translateY(-2px);
    }

    .privacy-summary-item {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 14px;
        font-weight: 500;
        color: var(--text-muted);
    }

    .privacy-summary-item i {
        font-size: 20px;
        color: var(--primary);
    }

    .privacy-summary-divider {
        width: 1px;
        height: 30px;
        background: var(--border-color);
        opacity: 0.3;
    }

    /* ============================================
    SECCIÓN CTA
    ============================================ */
    .privacy-cta-section {
        padding: 40px 5% 80px;
        max-width: 800px;
        margin: 0 auto;
    }

    .privacy-cta-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 24px;
        padding: 48px 40px;
        text-align: center;
        position: relative;
        overflow: hidden;
        transition: all 0.4s ease;
    }

    .privacy-cta-card:hover {
        transform: translateY(-4px);
        border-color: var(--text-muted);
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    }

    .privacy-cta-glow {
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse at center, rgba(166, 166, 166, 0.03) 0%, transparent 70%);
        pointer-events: none;
    }

    .privacy-cta-icon {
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

    .privacy-cta-card h2 {
        font-size: 28px;
        font-weight: 800;
        font-family: 'Montserrat', sans-serif;
        color: var(--text-main);
        margin-bottom: 8px;
        position: relative;
    }

    .privacy-cta-highlight {
        background: linear-gradient(135deg, var(--text-main), var(--primary));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .privacy-cta-card p {
        color: var(--text-muted);
        font-size: 16px;
        margin-bottom: 24px;
        position: relative;
    }

    .privacy-cta-buttons {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 12px;
        position: relative;
    }

    .privacy-cta-btn {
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

    .privacy-cta-btn:hover {
        background: var(--text-main);
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(242, 242, 242, 0.1);
    }

    .privacy-cta-btn-outline {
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

    .privacy-cta-btn-outline:hover {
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
        .privacy-hero {
            padding: 80px 5% 60px;
            min-height: auto;
        }

        .privacy-hero-title {
            font-size: 32px;
        }

        .privacy-hero-desc {
            font-size: 15px;
        }

        .privacy-content {
            padding: 40px 4% 60px;
        }

        .privacy-card {
            flex-direction: column;
            align-items: flex-start;
            padding: 20px;
        }

        .privacy-card-content h2 {
            font-size: 18px;
        }

        .privacy-card-content p {
            font-size: 14px;
        }

        .privacy-card-content ul li {
            font-size: 13px;
        }

        .privacy-summary {
            flex-direction: column;
            padding: 20px;
            gap: 12px;
        }

        .privacy-summary-divider {
            width: 80%;
            height: 1px;
        }

        .privacy-cta-card {
            padding: 32px 20px;
        }

        .privacy-cta-card h2 {
            font-size: 24px;
        }

        .privacy-cta-buttons {
            flex-direction: column;
        }

        .privacy-cta-btn,
        .privacy-cta-btn-outline {
            width: 100%;
            justify-content: center;
        }

        .privacy-glow-orb.orb-1 {
            width: 200px;
            height: 200px;
        }

        .privacy-glow-orb.orb-2 {
            width: 150px;
            height: 150px;
        }

        .privacy-hero-date {
            font-size: 12px;
        }
    }

    @media (max-width: 480px) {
        .privacy-hero-title {
            font-size: 26px;
        }

        .privacy-hero-badge {
            font-size: 11px;
            padding: 6px 14px;
        }

        .privacy-card {
            padding: 16px;
        }

        .privacy-card-icon {
            width: 40px;
            height: 40px;
            font-size: 18px;
        }

        .privacy-card-content h2 {
            font-size: 16px;
        }

        .privacy-badge {
            font-size: 12px;
            padding: 4px 12px;
        }

        .privacy-badge i {
            font-size: 12px;
        }

        .privacy-summary-item {
            font-size: 13px;
        }

        .privacy-cta-btn {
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