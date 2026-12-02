@extends('layouts.base')
@section('title', 'Sobre Nosotros | EtnoVox')
@section('contenido')

{{-- ============================================
HERO SOBRE NOSOTROS
============================================ --}}
<section class="about-hero">
    <div class="about-hero-bg">
        <div class="about-hero-gradient"></div>
        <div class="about-hero-pattern"></div>
        <div class="about-glow-orb orb-1"></div>
        <div class="about-glow-orb orb-2"></div>
    </div>

    <div class="about-hero-content">
        <div class="about-hero-badge animate-on-scroll">
            <i class="bi bi-people-fill"></i>
            <span>Sobre Nosotros</span>
        </div>

        <h1 class="about-hero-title animate-on-scroll" style="animation-delay: 0.1s;">
            Rompiendo <span class="about-highlight">barreras lingüísticas</span>
        </h1>

        <p class="about-hero-desc animate-on-scroll" style="animation-delay: 0.2s;">
            Conoce el propósito, la misión y el compromiso social de EtnoVox.
        </p>
    </div>
</section>

{{-- ============================================
SECCIÓN: QUIÉNES SOMOS
============================================ --}}
<section class="about-section">
    <div class="about-container">
        <div class="about-grid">
            <div class="about-text animate-on-scroll">
                <span class="about-section-badge">Quiénes somos</span>
                <h2>Una iniciativa tecnológica <span class="about-section-highlight">con impacto social</span></h2>
                <p>
                    EtnoVox es una iniciativa tecnológica enfocada en eliminar las
                    barreras de comunicación entre personas de diferentes culturas
                    mediante el uso de Inteligencia Artificial.
                </p>
                <p>
                    Nuestro proyecto busca contribuir a una comunicación más inclusiva,
                    precisa y eficiente en diversos sectores, promoviendo la equidad
                    lingüística y el respeto por la diversidad cultural.
                </p>
                <div class="about-mission-vision">
                    <div class="about-mv-item">
                        <div class="about-mv-icon"><i class="bi bi-bullseye"></i></div>
                        <div>
                            <h4>Misión</h4>
                            <p>Desarrollar soluciones tecnológicas de IA que eliminen las barreras de comunicación entre personas de diferentes culturas.</p>
                        </div>
                    </div>
                    <div class="about-mv-item">
                        <div class="about-mv-icon"><i class="bi bi-eye"></i></div>
                        <div>
                            <h4>Visión</h4>
                            <p>Consolidarnos como líder en herramientas de traducción para lenguas indígenas en México y Latinoamérica.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="about-image animate-on-scroll" style="animation-delay: 0.2s;">
                <div class="about-image-wrapper">
                    <div class="about-image-placeholder">
                        <i class="bi bi-translate"></i>
                    </div>
                    <div class="about-image-floating about-float-1">
                        <i class="bi bi-people"></i>
                        <span>Equipo diverso</span>
                    </div>
                    <div class="about-image-floating about-float-2">
                        <i class="bi bi-robot"></i>
                        <span>IA especializada</span>
                    </div>
                    <div class="about-image-floating about-float-3">
                        <i class="bi bi-globe2"></i>
                        <span>Impacto social</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================
SECCIÓN: VALORES
============================================ --}}
<section class="about-values-section">
    <div class="about-container">
        <div class="about-values-header animate-on-scroll">
            <span class="about-section-badge">Valores</span>
            <h2>Lo que nos <span class="about-section-highlight">impulsa</span></h2>
            <p>Nuestros valores guían cada decisión que tomamos como equipo.</p>
        </div>

        <div class="about-values-grid">
            <div class="about-value-card animate-on-scroll" style="animation-delay: 0s;">
                <div class="about-value-icon">
                    <i class="bi bi-shield-check"></i>
                </div>
                <h3>Responsabilidad</h3>
                <p>Actuamos con compromiso y ética en todo lo que hacemos.</p>
            </div>

            <div class="about-value-card animate-on-scroll" style="animation-delay: 0.1s;">
                <div class="about-value-icon">
                    <i class="fa-solid fa-handshake"></i>
                </div>
                <h3>Respeto</h3>
                <p>Valoramos la diversidad cultural y lingüística de las comunidades.</p>
            </div>

            <div class="about-value-card animate-on-scroll" style="animation-delay: 0.2s;">
                <div class="about-value-icon">
                    <i class="bi bi-lightbulb"></i>
                </div>
                <h3>Innovación</h3>
                <p>Desarrollamos tecnología con un propósito social transformador.</p>
            </div>

            <div class="about-value-card animate-on-scroll" style="animation-delay: 0.3s;">
                <div class="about-value-icon">
                    <i class="bi bi-chat-dots"></i>
                </div>
                <h3>Precisión lingüística</h3>
                <p>Buscamos la máxima calidad en cada traducción.</p>
            </div>

            <div class="about-value-card animate-on-scroll" style="animation-delay: 0.4s;">
                <div class="about-value-icon">
                    <i class="fa fa-balance-scale"></i>
                </div>
                <h3>Equidad</h3>
                <p>Trabajamos para que todos tengan acceso a la comunicación.</p>
            </div>

            <div class="about-value-card animate-on-scroll" style="animation-delay: 0.5s;">
                <div class="about-value-icon">
                    <i class="bi bi-lock"></i>
                </div>
                <h3>Integridad</h3>
                <p>Manejamos los datos con total transparencia y seguridad.</p>
            </div>
        </div>
    </div>
</section>

{{-- ============================================
SECCIÓN: MATRIZ FODA
============================================ --}}
<section class="about-foda-section">
    <div class="about-container">
        <div class="about-foda-header animate-on-scroll">
            <span class="about-section-badge">Análisis</span>
            <h2>Matriz <span class="about-section-highlight">FODA</span></h2>
            <p>Un análisis de nuestras fortalezas, oportunidades, debilidades y amenazas.</p>
        </div>

        <div class="about-foda-grid">
            <div class="about-foda-card foda-fortalezas animate-on-scroll" style="animation-delay: 0s;">
                <div class="about-foda-icon"><i class="bi bi-arrow-up-circle"></i></div>
                <h3>Fortalezas</h3>
                <ul>
                    <li>Solución con alto impacto social</li>
                    <li>Metodologías ágiles de trabajo</li>
                    <li>Equipo con experiencia en tecnologías nuevas</li>
                    <li>Escalabilidad hacia otras lenguas indígenas</li>
                </ul>
            </div>

            <div class="about-foda-card foda-oportunidades animate-on-scroll" style="animation-delay: 0.1s;">
                <div class="about-foda-icon"><i class="bi bi-plus-circle"></i></div>
                <h3>Oportunidades</h3>
                <ul>
                    <li>Creciente interés institucional</li>
                    <li>Alianzas estratégicas</li>
                    <li>Apoyos gubernamentales y universitarios</li>
                    <li>Evolución constante de las tecnologías</li>
                </ul>
            </div>

            <div class="about-foda-card foda-debilidades animate-on-scroll" style="animation-delay: 0.2s;">
                <div class="about-foda-icon"><i class="bi bi-arrow-down-circle"></i></div>
                <h3>Debilidades</h3>
                <ul>
                    <li>Complejidad para alcanzar máxima precisión</li>
                    <li>Dependencia de expertos lingüísticos</li>
                    <li>Necesidad de inversión inicial</li>
                    <li>Equipo en crecimiento empresarial</li>
                </ul>
            </div>

            <div class="about-foda-card foda-amenazas animate-on-scroll" style="animation-delay: 0.3s;">
                <div class="about-foda-icon"><i class="bi bi-dash-circle"></i></div>
                <h3>Amenazas</h3>
                <ul>
                    <li>Competencia de grandes empresas</li>
                    <li>Resistencia al cambio</li>
                    <li>Limitaciones tecnológicas</li>
                    <li>Riesgos por errores de traducción</li>
                </ul>
            </div>
        </div>
    </div>
</section>


{{-- ============================================
ESTILOS EXCLUSIVOS
============================================ --}}
<style>
    /* ============================================
    HERO SOBRE NOSOTROS
    ============================================ */
    .about-hero {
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

    .about-hero-bg {
        position: absolute;
        inset: 0;
        z-index: 0;
    }

    .about-hero-gradient {
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse at 30% 50%, rgba(166, 166, 166, 0.06) 0%, transparent 60%);
    }

    .about-hero-pattern {
        position: absolute;
        inset: 0;
        background-image:
            radial-gradient(circle at 20% 30%, rgba(166, 166, 166, 0.03) 0%, transparent 50%),
            radial-gradient(circle at 80% 70%, rgba(166, 166, 166, 0.02) 0%, transparent 50%);
    }

    .about-glow-orb {
        position: absolute;
        border-radius: 50%;
        filter: blur(80px);
        opacity: 0.12;
        animation: pulseGlowAbout 4s ease-in-out infinite;
    }

    .about-glow-orb.orb-1 {
        width: 350px;
        height: 350px;
        background: rgba(166, 166, 166, 0.12);
        top: -80px;
        right: 10%;
    }

    .about-glow-orb.orb-2 {
        width: 250px;
        height: 250px;
        background: rgba(242, 242, 242, 0.06);
        bottom: -50px;
        left: 20%;
        animation-delay: 1.5s;
    }

    @keyframes pulseGlowAbout {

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

    .about-hero-content {
        position: relative;
        z-index: 2;
        max-width: 700px;
    }

    .about-hero-badge {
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

    .about-hero-badge i {
        font-size: 16px;
        color: var(--primary);
    }

    .about-hero-title {
        font-size: 52px;
        font-weight: 900;
        font-family: 'Montserrat', sans-serif;
        color: var(--text-main);
        letter-spacing: -1.5px;
        line-height: 1.08;
        margin-bottom: 16px;
    }

    .about-highlight {
        background: linear-gradient(135deg, var(--text-main), var(--primary));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .about-hero-desc {
        font-size: 18px;
        color: var(--text-muted);
        line-height: 1.7;
        max-width: 540px;
        margin: 0 auto;
    }

    /* ============================================
    SECCIÓN QUIÉNES SOMOS
    ============================================ */
    .about-section {
        padding: 60px 5% 80px;
        max-width: 1200px;
        margin: 0 auto;
    }

    .about-section-badge {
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

    .about-section-highlight {
        background: linear-gradient(135deg, var(--text-main), var(--primary));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .about-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 60px;
        align-items: center;
    }

    .about-text h2 {
        font-size: 36px;
        font-weight: 800;
        font-family: 'Montserrat', sans-serif;
        color: var(--text-main);
        letter-spacing: -1px;
        margin-bottom: 16px;
    }

    .about-text p {
        color: var(--text-muted);
        font-size: 16px;
        line-height: 1.8;
        margin-bottom: 16px;
    }

    .about-mission-vision {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-top: 24px;
    }

    .about-mv-item {
        display: flex;
        gap: 14px;
        align-items: flex-start;
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 16px 18px;
        transition: all 0.3s ease;
    }

    .about-mv-item:hover {
        border-color: var(--text-muted);
        transform: translateY(-2px);
    }

    .about-mv-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: rgba(166, 166, 166, 0.06);
        color: var(--primary);
        flex-shrink: 0;
        font-size: 18px;
    }

    .about-mv-item h4 {
        font-size: 14px;
        font-weight: 700;
        color: var(--text-main);
        margin-bottom: 2px;
        font-family: 'Montserrat', sans-serif;
    }

    .about-mv-item p {
        font-size: 13px;
        color: var(--text-muted);
        line-height: 1.5;
        margin: 0;
    }

    /* ============================================
    IMAGEN LATERAL
    ============================================ */
    .about-image {
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .about-image-wrapper {
        position: relative;
        width: 100%;
        max-width: 450px;
        aspect-ratio: 1/1;
    }

    .about-image-placeholder {
        width: 100%;
        height: 100%;
        border-radius: 24px;
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 80px;
        color: var(--primary);
        transition: all 0.3s ease;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    }

    .about-image-placeholder:hover {
        transform: scale(1.02);
        border-color: var(--text-muted);
    }

    .about-image-floating {
        position: absolute;
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 10px 16px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13px;
        font-weight: 500;
        color: var(--text-main);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.3);
        animation: floatAbout 6s ease-in-out infinite;
        backdrop-filter: blur(10px);
    }

    .about-image-floating i {
        font-size: 18px;
        color: var(--primary);
    }

    .about-float-1 {
        top: -10px;
        right: -10px;
        animation-delay: 0s;
    }

    .about-float-2 {
        bottom: 20%;
        left: -20px;
        animation-delay: 2s;
    }

    .about-float-3 {
        bottom: -10px;
        right: 20%;
        animation-delay: 4s;
    }

    @keyframes floatAbout {
        0%,
        100% {
            transform: translateY(0px);
        }
        50% {
            transform: translateY(-10px);
        }
    }

    /* ============================================
    SECCIÓN VALORES
    ============================================ */
    .about-values-section {
        padding: 60px 5% 80px;
        max-width: 1200px;
        margin: 0 auto;
    }

    .about-values-header {
        text-align: center;
        max-width: 700px;
        margin: 0 auto 48px;
    }

    .about-values-header h2 {
        font-size: 36px;
        font-weight: 800;
        font-family: 'Montserrat', sans-serif;
        color: var(--text-main);
        letter-spacing: -1px;
        margin-bottom: 8px;
    }

    .about-values-header p {
        color: var(--text-muted);
        font-size: 16px;
    }

    .about-values-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .about-value-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 28px 24px;
        text-align: center;
        transition: all 0.3s ease;
    }

    .about-value-card:hover {
        transform: translateY(-6px);
        border-color: var(--text-muted);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.2);
    }

    .about-value-icon {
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

    .about-value-card:hover .about-value-icon {
        background: rgba(166, 166, 166, 0.12);
        transform: scale(1.05) rotate(-3deg);
    }

    .about-value-card h3 {
        font-size: 18px;
        font-weight: 700;
        color: var(--text-main);
        margin-bottom: 8px;
        font-family: 'Montserrat', sans-serif;
    }

    .about-value-card p {
        font-size: 14px;
        color: var(--text-muted);
        line-height: 1.6;
    }

    /* ============================================
    SECCIÓN FODA
    ============================================ */
    .about-foda-section {
        padding: 60px 5% 80px;
        max-width: 1200px;
        margin: 0 auto;
    }

    .about-foda-header {
        text-align: center;
        max-width: 700px;
        margin: 0 auto 48px;
    }

    .about-foda-header h2 {
        font-size: 36px;
        font-weight: 800;
        font-family: 'Montserrat', sans-serif;
        color: var(--text-main);
        letter-spacing: -1px;
        margin-bottom: 8px;
    }

    .about-foda-header p {
        color: var(--text-muted);
        font-size: 16px;
    }

    .about-foda-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
    }

    .about-foda-card {
        border-radius: 16px;
        padding: 24px 20px;
        transition: all 0.3s ease;
        border: 1px solid var(--border-color);
        background: var(--bg-card);
    }

    .about-foda-card:hover {
        transform: translateY(-4px);
        border-color: var(--text-muted);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.2);
    }

    .about-foda-icon {
        font-size: 32px;
        margin-bottom: 12px;
        display: block;
    }

    .foda-fortalezas .about-foda-icon {
        color: #34d399;
    }

    .foda-oportunidades .about-foda-icon {
        color: #60a5fa;
    }

    .foda-debilidades .about-foda-icon {
        color: #f59e0b;
    }

    .foda-amenazas .about-foda-icon {
        color: #f87171;
    }

    .about-foda-card h3 {
        font-size: 16px;
        font-weight: 700;
        color: var(--text-main);
        margin-bottom: 12px;
        font-family: 'Montserrat', sans-serif;
    }

    .about-foda-card ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .about-foda-card ul li {
        color: var(--text-muted);
        font-size: 13px;
        padding: 4px 0;
        padding-left: 18px;
        position: relative;
        line-height: 1.5;
    }

    .about-foda-card ul li::before {
        content: '•';
        position: absolute;
        left: 0;
        color: var(--text-muted);
        opacity: 0.5;
    }

    .foda-fortalezas ul li::before {
        color: #34d399;
    }
    .foda-oportunidades ul li::before {
        color: #60a5fa;
    }
    .foda-debilidades ul li::before {
        color: #f59e0b;
    }
    .foda-amenazas ul li::before {
        color: #f87171;
    }

    /* ============================================
    SECCIÓN CTA
    ============================================ */
    .about-cta-section {
        padding: 40px 5% 80px;
        max-width: 800px;
        margin: 0 auto;
    }

    .about-cta-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 24px;
        padding: 48px 40px;
        text-align: center;
        position: relative;
        overflow: hidden;
        transition: all 0.4s ease;
    }

    .about-cta-card:hover {
        transform: translateY(-4px);
        border-color: var(--text-muted);
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    }

    .about-cta-glow {
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse at center, rgba(166, 166, 166, 0.03) 0%, transparent 70%);
        pointer-events: none;
    }

    .about-cta-icon {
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

    .about-cta-card h2 {
        font-size: 28px;
        font-weight: 800;
        font-family: 'Montserrat', sans-serif;
        color: var(--text-main);
        margin-bottom: 8px;
        position: relative;
    }

    .about-cta-highlight {
        background: linear-gradient(135deg, var(--text-main), var(--primary));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .about-cta-card p {
        color: var(--text-muted);
        font-size: 16px;
        margin-bottom: 24px;
        position: relative;
    }

    .about-cta-buttons {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 12px;
        position: relative;
    }

    .about-cta-btn {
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

    .about-cta-btn:hover {
        background: var(--text-main);
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(242, 242, 242, 0.1);
    }

    .about-cta-btn-outline {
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

    .about-cta-btn-outline:hover {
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
    @media (max-width: 1024px) {
        .about-grid {
            grid-template-columns: 1fr;
            gap: 40px;
        }

        .about-values-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .about-foda-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .about-hero {
            padding: 80px 5% 60px;
            min-height: auto;
        }

        .about-hero-title {
            font-size: 32px;
        }

        .about-hero-desc {
            font-size: 15px;
        }

        .about-section {
            padding: 40px 4% 60px;
        }

        .about-text h2 {
            font-size: 28px;
        }

        .about-mission-vision {
            grid-template-columns: 1fr;
        }

        .about-image-wrapper {
            max-width: 320px;
        }

        .about-image-placeholder {
            font-size: 50px;
        }

        .about-image-floating {
            font-size: 11px;
            padding: 6px 12px;
        }

        .about-float-1 {
            top: -5px;
            right: -5px;
        }

        .about-float-2 {
            left: -10px;
        }

        .about-float-3 {
            right: 10%;
        }

        .about-values-grid {
            grid-template-columns: 1fr;
            max-width: 400px;
            margin: 0 auto;
        }

        .about-values-header h2 {
            font-size: 28px;
        }

        .about-foda-grid {
            grid-template-columns: 1fr 1fr;
        }

        .about-foda-header h2 {
            font-size: 28px;
        }

        .about-cta-card {
            padding: 32px 20px;
        }

        .about-cta-card h2 {
            font-size: 24px;
        }

        .about-cta-buttons {
            flex-direction: column;
        }

        .about-cta-btn,
        .about-cta-btn-outline {
            width: 100%;
            justify-content: center;
        }

        .about-glow-orb.orb-1 {
            width: 200px;
            height: 200px;
        }

        .about-glow-orb.orb-2 {
            width: 150px;
            height: 150px;
        }
    }

    @media (max-width: 480px) {
        .about-hero-title {
            font-size: 26px;
        }

        .about-hero-badge {
            font-size: 11px;
            padding: 6px 14px;
        }

        .about-text h2 {
            font-size: 24px;
        }

        .about-text p {
            font-size: 14px;
        }

        .about-foda-grid {
            grid-template-columns: 1fr;
        }

        .about-foda-card {
            padding: 18px 16px;
        }

        .about-image-placeholder {
            font-size: 40px;
        }

        .about-image-floating {
            font-size: 10px;
            padding: 4px 10px;
            gap: 6px;
        }

        .about-image-floating i {
            font-size: 14px;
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