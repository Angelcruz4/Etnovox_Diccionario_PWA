@extends('layouts.base')
@section('title', 'Descargar EtnoVox | Rompe barreras lingüísticas')
@section('contenido')

{{-- ============================================
HERO DE DESCARGA
============================================ --}}
<section class="download-hero-modern">
    <div class="download-hero-bg">
        <div class="download-hero-gradient"></div>
        <div class="download-hero-pattern"></div>
        <div class="download-glow-orb orb-1"></div>
        <div class="download-glow-orb orb-2"></div>
    </div>

    <div class="download-hero-content">
        <div class="download-hero-badge animate-on-scroll">
            <i class="bi bi-download"></i>
            <span>Descarga gratuita</span>
        </div>

        <h1 class="download-hero-title animate-on-scroll" style="animation-delay: 0.1s;">
            Lleva EtnoVox <br>
            <span class="download-highlight">en tu bolsillo</span>
        </h1>

        <p class="download-hero-desc animate-on-scroll" style="animation-delay: 0.2s;">
            Traduce entre <strong>Español</strong> y <strong>Tzeltal</strong> desde tu dispositivo móvil.
            Disponible para iOS y Android.
        </p>

        <div class="download-hero-buttons animate-on-scroll" style="animation-delay: 0.3s;">
            <a href="https://www.apple.com/app-store/" target="_blank" rel="noopener noreferrer" class="download-btn-primary">
                <i class="bi bi-apple"></i>
                <div class="download-btn-text">
                    <span class="download-btn-small">Descargar para</span>
                    <span class="download-btn-large">App Store</span>
                </div>
            </a>

            <a href="https://play.google.com/store" target="_blank" rel="noopener noreferrer" class="download-btn-primary">
                <i class="bi bi-google-play"></i>
                <div class="download-btn-text">
                    <span class="download-btn-small">Descargar para</span>
                    <span class="download-btn-large">Google Play</span>
                </div>
            </a>
        </div>

        <div class="download-hero-stats animate-on-scroll" style="animation-delay: 0.4s;">
            <div class="download-stat">
                <span class="download-stat-number">2</span>
                <span class="download-stat-label">Idiomas soportados</span>
            </div>
            <div class="download-stat-divider"></div>
            <div class="download-stat">
                <span class="download-stat-number">100%</span>
                <span class="download-stat-label">Privacidad garantizada</span>
            </div>
            <div class="download-stat-divider"></div>
            <div class="download-stat">
                <span class="download-stat-number">IA</span>
                <span class="download-stat-label">Traducción inteligente</span>
            </div>
        </div>
    </div>

    {{-- Mockup de teléfono decorativo --}}
    <div class="download-hero-mockup animate-on-scroll" style="animation-delay: 0.3s;">
        <div class="mockup-phone">
            <div class="mockup-notch"></div>
            <div class="mockup-screen">
                <div class="mockup-app-icon">
                    <img src="{{ asset('img/Icono_Aplicacion.png') }}" alt="EtnoVox" class="mockup-logo">
                </div>
                <div class="mockup-app-name">EtnoVox</div>
                <div class="mockup-app-sub">Traducción IA</div>
                <div class="mockup-app-badge">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>Listo para usar</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================
SECCIÓN: BENEFICIOS DE LA APP
============================================ --}}
<section class="download-features-section">
    <div class="download-features-container">
        <div class="download-features-header animate-on-scroll">
            <span class="download-section-badge">Características</span>
            <h2>Todo lo que <span class="download-section-highlight">necesitas</span></h2>
            <p>La aplicación móvil de EtnoVox está diseñada para facilitar la comunicación sin barreras.</p>
        </div>

        <div class="download-features-grid">
            <div class="download-feature-card animate-on-scroll" style="animation-delay: 0s;">
                <div class="download-feature-icon">
                    <i class="bi bi-translate"></i>
                </div>
                <h3>Traducción instantánea</h3>
                <p>Traduce en tiempo real entre Español y Tzeltal con precisión y velocidad.</p>
            </div>

            <div class="download-feature-card animate-on-scroll" style="animation-delay: 0.1s;">
                <div class="download-feature-icon">
                    <i class="bi bi-mic"></i>
                </div>
                <h3>Voz a voz</h3>
                <p>Habla y la app traduce automáticamente. Comunicación fluida y natural.</p>
            </div>

            <div class="download-feature-card animate-on-scroll" style="animation-delay: 0.2s;">
                <div class="download-feature-icon">
                    <i class="bi bi-shield-check"></i>
                </div>
                <h3>Privacidad total</h3>
                <p>Tus conversaciones están protegidas. No almacenamos datos sensibles.</p>
            </div>

            <div class="download-feature-card animate-on-scroll" style="animation-delay: 0.3s;">
                <div class="download-feature-icon">
                    <i class="bi bi-phone"></i>
                </div>
                <h3>Fácil de usar</h3>
                <p>Interfaz intuitiva diseñada para que cualquiera pueda usarla sin complicaciones.</p>
            </div>

            <div class="download-feature-card animate-on-scroll" style="animation-delay: 0.4s;">
                <div class="download-feature-icon">
                    <i class="bi bi-lightning-charge"></i>
                </div>
                <h3>Rápida y ligera</h3>
                <p>App optimizada para un rendimiento rápido y bajo consumo de recursos.</p>
            </div>

            <div class="download-feature-card animate-on-scroll" style="animation-delay: 0.5s;">
                <div class="download-feature-icon">
                    <i class="bi bi-globe2"></i>
                </div>
                <h3>Culturalmente relevante</h3>
                <p>Vocabulario y expresiones adaptadas al contexto cultural Tzeltal.</p>
            </div>
        </div>
    </div>
</section>

{{-- ============================================
SECCIÓN: DISPOSITIVOS
============================================ --}}
<section class="download-devices-section">
    <div class="download-devices-container">
        <div class="download-devices-header animate-on-scroll">
            <span class="download-section-badge">Dispositivos</span>
            <h2>Disponible en <span class="download-section-highlight">tus dispositivos móviles</span></h2>
            <p>Lleva EtnoVox en tu teléfono o tablet. Siempre contigo.</p>
        </div>

        <div class="download-devices-grid">
            <div class="download-device-card animate-on-scroll" style="animation-delay: 0s;">
                <div class="download-device-icon">
                    <i class="bi bi-phone"></i>
                </div>
                <h3>iPhone</h3>
                <p>iOS 14+</p>
            </div>

            <div class="download-device-card animate-on-scroll" style="animation-delay: 0.1s;">
                <div class="download-device-icon">
                    <i class="bi bi-phone"></i>
                </div>
                <h3>Android</h3>
                <p>Android 8+</p>
            </div>

            <div class="download-device-card animate-on-scroll" style="animation-delay: 0.2s;">
                <div class="download-device-icon">
                    <i class="bi bi-tablet"></i>
                </div>
                <h3>Tablet</h3>
                <p>iPadOS y Android tablets</p>
            </div>
        </div>
    </div>
</section>

{{-- ============================================
SECCIÓN: CTA FINAL
============================================ --}}
<section class="download-cta-section">
    <div class="download-cta-card animate-on-scroll glass-effect">
        <div class="download-cta-glow"></div>
        <div class="download-cta-icon">
            <i class="bi bi-rocket-takeoff"></i>
        </div>
        <h2>¿Listo para <span class="download-cta-highlight">romper barreras</span>?</h2>
        <p>Descarga EtnoVox gratis y comienza a comunicarte sin límites.</p>
        <div class="download-cta-buttons">
            <a href="https://www.apple.com/app-store/" target="_blank" rel="noopener noreferrer" class="download-cta-btn">
                <i class="bi bi-apple"></i>
                <span>App Store</span>
            </a>
            <a href="https://play.google.com/store" target="_blank" rel="noopener noreferrer" class="download-cta-btn">
                <i class="bi bi-google-play"></i>
                <span>Google Play</span>
            </a>
        </div>
        <span class="download-cta-legal">Gratuito. Sin tarjeta de crédito requerida.</span>
    </div>
</section>

{{-- ============================================
ESTILOS EXCLUSIVOS
============================================ --}}
<style>
    /* ============================================
    HERO DE DESCARGA
    ============================================ */
    .download-hero-modern {
        position: relative;
        padding: 80px 5% 60px;
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: space-between;
        overflow: hidden;
        background: var(--bg-base);
        gap: 40px;
    }

    .download-hero-bg {
        position: absolute;
        inset: 0;
        z-index: 0;
    }

    .download-hero-gradient {
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse at 30% 50%, rgba(166, 166, 166, 0.06) 0%, transparent 60%);
    }

    .download-hero-pattern {
        position: absolute;
        inset: 0;
        background-image:
            radial-gradient(circle at 20% 30%, rgba(166, 166, 166, 0.03) 0%, transparent 50%),
            radial-gradient(circle at 80% 70%, rgba(166, 166, 166, 0.02) 0%, transparent 50%);
    }

    .download-glow-orb {
        position: absolute;
        border-radius: 50%;
        filter: blur(80px);
        opacity: 0.12;
        animation: pulseGlowDownload 4s ease-in-out infinite;
    }

    .download-glow-orb.orb-1 {
        width: 350px;
        height: 350px;
        background: rgba(166, 166, 166, 0.12);
        top: -80px;
        right: 10%;
    }

    .download-glow-orb.orb-2 {
        width: 250px;
        height: 250px;
        background: rgba(242, 242, 242, 0.06);
        bottom: -50px;
        left: 20%;
        animation-delay: 1.5s;
    }

    @keyframes pulseGlowDownload {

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

    .download-hero-content {
        position: relative;
        z-index: 2;
        flex: 1;
        max-width: 550px;
    }

    .download-hero-badge {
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

    .download-hero-badge i {
        font-size: 16px;
        color: var(--primary);
    }

    .download-hero-title {
        font-size: 52px;
        font-weight: 900;
        font-family: 'Montserrat', sans-serif;
        color: var(--text-main);
        letter-spacing: -1.5px;
        line-height: 1.08;
        margin-bottom: 16px;
    }

    .download-highlight {
        background: linear-gradient(135deg, var(--text-main), var(--primary));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .download-hero-desc {
        font-size: 18px;
        color: var(--text-muted);
        line-height: 1.7;
        margin-bottom: 32px;
        max-width: 460px;
    }

    .download-hero-desc strong {
        color: var(--text-main);
    }

    .download-hero-buttons {
        display: flex;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 48px;
    }

    .download-btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 14px;
        padding: 12px 24px;
        background: var(--text-main);
        color: var(--bg-base);
        border-radius: 14px;
        text-decoration: none;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        border: none;
        cursor: pointer;
        flex: 1;
        min-width: 180px;
    }

    .download-btn-primary:hover {
        transform: translateY(-3px) scale(1.02);
        box-shadow: 0 12px 40px rgba(242, 242, 242, 0.12);
    }

    .download-btn-primary i {
        font-size: 32px;
    }

    .download-btn-text {
        display: flex;
        flex-direction: column;
        line-height: 1.2;
    }

    .download-btn-small {
        font-size: 11px;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        opacity: 0.7;
    }

    .download-btn-large {
        font-size: 18px;
        font-weight: 700;
    }

    .download-hero-stats {
        display: flex;
        align-items: center;
        gap: 24px;
        flex-wrap: wrap;
    }

    .download-stat {
        display: flex;
        flex-direction: column;
    }

    .download-stat-number {
        font-size: 24px;
        font-weight: 800;
        color: var(--text-main);
        font-family: 'Montserrat', sans-serif;
        letter-spacing: -0.5px;
    }

    .download-stat-label {
        font-size: 13px;
        color: var(--text-muted);
        font-weight: 500;
    }

    .download-stat-divider {
        width: 1px;
        height: 32px;
        background: var(--border-color);
        opacity: 0.3;
    }

    /* ============================================
    MOCKUP DE TELÉFONO
    ============================================ */
    .download-hero-mockup {
        position: relative;
        z-index: 2;
        flex-shrink: 0;
    }

    .mockup-phone {
        width: 220px;
        height: 440px;
        background: var(--bg-card);
        border: 2px solid var(--border-color);
        border-radius: 32px;
        padding: 12px;
        position: relative;
        box-shadow: 0 30px 80px rgba(0, 0, 0, 0.5);
        transition: transform 0.3s ease;
    }

    .mockup-phone:hover {
        transform: translateY(-8px) rotate(-2deg);
    }

    .mockup-notch {
        width: 80px;
        height: 20px;
        background: var(--bg-base);
        border-radius: 0 0 16px 16px;
        margin: -12px auto 16px;
        position: relative;
    }

    .mockup-notch::after {
        content: '';
        position: absolute;
        top: 6px;
        left: 50%;
        transform: translateX(-50%);
        width: 40px;
        height: 6px;
        background: var(--border-color);
        border-radius: 4px;
        opacity: 0.3;
    }

    .mockup-screen {
        background: var(--bg-base);
        border-radius: 16px;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 20px;
        text-align: center;
    }

    .mockup-app-icon {
        width: 72px;
        height: 72px;
        border-radius: 18px;
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 12px;
        transition: transform 0.3s ease;
    }

    .mockup-phone:hover .mockup-app-icon {
        transform: scale(1.05);
    }

    .mockup-logo {
        width: 50px;
        height: 50px;
        object-fit: contain;
        filter: brightness(0) invert(1);
    }

    .mockup-app-name {
        font-size: 20px;
        font-weight: 700;
        color: var(--text-main);
        font-family: 'Montserrat', sans-serif;
        letter-spacing: -0.5px;
    }

    .mockup-app-sub {
        font-size: 13px;
        color: var(--text-muted);
        margin-top: 2px;
    }

    .mockup-app-badge {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-top: 12px;
        padding: 4px 14px;
        background: rgba(52, 211, 153, 0.12);
        border: 1px solid rgba(52, 211, 153, 0.15);
        border-radius: 100px;
        font-size: 12px;
        color: #34d399;
        font-weight: 600;
    }

    .mockup-app-badge i {
        font-size: 14px;
    }

    /* ============================================
    SECCIÓN CARACTERÍSTICAS
    ============================================ */
    .download-features-section {
        padding: 60px 5% 80px;
        max-width: 1200px;
        margin: 0 auto;
    }

    .download-features-header {
        text-align: center;
        max-width: 700px;
        margin: 0 auto 48px;
    }

    .download-section-badge {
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

    .download-features-header h2 {
        font-size: 36px;
        font-weight: 800;
        font-family: 'Montserrat', sans-serif;
        color: var(--text-main);
        letter-spacing: -1px;
        margin-bottom: 8px;
    }

    .download-section-highlight {
        background: linear-gradient(135deg, var(--text-main), var(--primary));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .download-features-header p {
        color: var(--text-muted);
        font-size: 16px;
    }

    .download-features-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .download-feature-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 28px 24px;
        text-align: center;
        transition: all 0.3s ease;
    }

    .download-feature-card:hover {
        transform: translateY(-6px);
        border-color: var(--text-muted);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.2);
    }

    .download-feature-icon {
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

    .download-feature-card:hover .download-feature-icon {
        background: rgba(166, 166, 166, 0.12);
        transform: scale(1.05) rotate(-3deg);
    }

    .download-feature-card h3 {
        font-size: 18px;
        font-weight: 700;
        color: var(--text-main);
        margin-bottom: 8px;
        font-family: 'Montserrat', sans-serif;
    }

    .download-feature-card p {
        font-size: 14px;
        color: var(--text-muted);
        line-height: 1.6;
    }

    /* ============================================
    SECCIÓN DISPOSITIVOS
    ============================================ */
    .download-devices-section {
        padding: 60px 5% 80px;
        max-width: 1000px;
        margin: 0 auto;
    }

    .download-devices-header {
        text-align: center;
        max-width: 700px;
        margin: 0 auto 48px;
    }

    .download-devices-header h2 {
        font-size: 36px;
        font-weight: 800;
        font-family: 'Montserrat', sans-serif;
        color: var(--text-main);
        letter-spacing: -1px;
        margin-bottom: 8px;
    }

    .download-devices-header p {
        color: var(--text-muted);
        font-size: 16px;
    }

    .download-devices-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .download-device-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 32px 24px;
        text-align: center;
        transition: all 0.3s ease;
    }

    .download-device-card:hover {
        transform: translateY(-4px);
        border-color: var(--text-muted);
    }

    .download-device-icon {
        font-size: 40px;
        color: var(--primary);
        margin-bottom: 12px;
        display: block;
    }

    .download-device-card h3 {
        font-size: 20px;
        font-weight: 700;
        color: var(--text-main);
        font-family: 'Montserrat', sans-serif;
        margin-bottom: 4px;
    }

    .download-device-card p {
        font-size: 14px;
        color: var(--text-muted);
    }

    /* ============================================
    SECCIÓN CTA
    ============================================ */
    .download-cta-section {
        padding: 40px 5% 80px;
        max-width: 800px;
        margin: 0 auto;
    }

    .download-cta-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 24px;
        padding: 48px 40px;
        text-align: center;
        position: relative;
        overflow: hidden;
        transition: all 0.4s ease;
    }

    .download-cta-card:hover {
        transform: translateY(-4px);
        border-color: var(--text-muted);
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    }

    .download-cta-glow {
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse at center, rgba(166, 166, 166, 0.03) 0%, transparent 70%);
        pointer-events: none;
    }

    .download-cta-icon {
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

    .download-cta-card h2 {
        font-size: 28px;
        font-weight: 800;
        font-family: 'Montserrat', sans-serif;
        color: var(--text-main);
        margin-bottom: 8px;
        position: relative;
    }

    .download-cta-highlight {
        background: linear-gradient(135deg, var(--text-main), var(--primary));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .download-cta-card p {
        color: var(--text-muted);
        font-size: 16px;
        margin-bottom: 24px;
        position: relative;
    }

    .download-cta-buttons {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 12px;
        position: relative;
    }

    .download-cta-btn {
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

    .download-cta-btn:hover {
        background: var(--text-main);
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(242, 242, 242, 0.1);
    }

    .download-cta-btn i {
        font-size: 24px;
    }

    .download-cta-legal {
        display: block;
        margin-top: 12px;
        font-size: 13px;
        color: var(--text-muted);
        opacity: 0.6;
        position: relative;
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
    @media (max-width: 1024px) {
        .download-hero-title {
            font-size: 40px;
        }

        .download-features-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .download-hero-modern {
            flex-direction: column;
            padding: 60px 5% 40px;
            text-align: center;
            min-height: auto;
        }

        .download-hero-content {
            max-width: 100%;
        }

        .download-hero-title {
            font-size: 32px;
        }

        .download-hero-desc {
            max-width: 100%;
            font-size: 15px;
        }

        .download-hero-buttons {
            justify-content: center;
            flex-direction: column;
        }

        .download-btn-primary {
            min-width: 100%;
            justify-content: center;
        }

        .download-hero-stats {
            justify-content: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .download-stat-divider {
            display: none;
        }

        .download-hero-mockup {
            margin-top: 20px;
        }

        .mockup-phone {
            width: 180px;
            height: 360px;
        }

        .mockup-app-icon {
            width: 56px;
            height: 56px;
        }

        .mockup-logo {
            width: 36px;
            height: 36px;
        }

        .mockup-app-name {
            font-size: 16px;
        }

        .download-features-grid {
            grid-template-columns: 1fr;
            max-width: 400px;
            margin: 0 auto;
        }

        .download-features-header h2 {
            font-size: 28px;
        }

        .download-devices-grid {
            grid-template-columns: 1fr;
            max-width: 300px;
            margin: 0 auto;
        }

        .download-devices-header h2 {
            font-size: 28px;
        }

        .download-cta-card {
            padding: 32px 20px;
        }

        .download-cta-card h2 {
            font-size: 24px;
        }

        .download-cta-buttons {
            flex-direction: column;
        }

        .download-cta-btn {
            width: 100%;
            justify-content: center;
        }

        .download-glow-orb.orb-1 {
            width: 200px;
            height: 200px;
        }

        .download-glow-orb.orb-2 {
            width: 150px;
            height: 150px;
        }
    }

    @media (max-width: 480px) {
        .download-hero-title {
            font-size: 26px;
        }

        .download-hero-badge {
            font-size: 11px;
            padding: 6px 14px;
        }

        .mockup-phone {
            width: 150px;
            height: 300px;
            padding: 8px;
        }

        .mockup-notch {
            width: 60px;
            height: 16px;
            margin: -8px auto 12px;
        }

        .mockup-app-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
        }

        .mockup-logo {
            width: 28px;
            height: 28px;
        }

        .mockup-app-name {
            font-size: 14px;
        }

        .mockup-app-sub {
            font-size: 11px;
        }

        .mockup-app-badge {
            font-size: 10px;
            padding: 3px 10px;
        }

        .download-btn-primary {
            padding: 10px 18px;
        }

        .download-btn-primary i {
            font-size: 24px;
        }

        .download-btn-large {
            font-size: 15px;
        }

        .download-btn-small {
            font-size: 10px;
        }

        .download-stat-number {
            font-size: 20px;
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