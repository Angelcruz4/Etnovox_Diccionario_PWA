@extends('layouts.base')
@section('title', 'Equipo desarrollador | EtnoVox')
@section('contenido')

<section class="team-hero">
    <div class="team-hero-bg">
        <div class="team-hero-gradient"></div>
        <div class="team-hero-pattern"></div>
        <div class="team-glow-orb orb-1"></div>
        <div class="team-glow-orb orb-2"></div>
    </div>

    <div class="team-hero-content">
        <div class="team-hero-badge animate-on-scroll">
            <i class="bi bi-people-fill"></i>
            <span>Equipo desarrollador</span>
        </div>

        <h1 class="team-hero-title animate-on-scroll" style="animation-delay: 0.1s;">
            Personas detrás de <span class="team-highlight">EtnoVox</span>
        </h1>

        <p class="team-hero-desc animate-on-scroll" style="animation-delay: 0.2s;">
            Un grupo comprometido con la innovación, la inclusión cultural y la creación de soluciones tecnológicas con impacto social.
        </p>
    </div>
</section>

<section class="team-section">
    <div class="team-container">
        <div class="team-grid">
            <div class="team-card animate-on-scroll" style="animation-delay: 0s;">
                <div class="team-avatar">
                    <i class="bi bi-person-badge-fill"></i>
                </div>
                <h3>Ángel De Jesús Cruz López</h3>
                <p>Desarrollador</p>
            </div>

            <div class="team-card animate-on-scroll" style="animation-delay: 0.1s;">
                <div class="team-avatar">
                    <i class="bi bi-person-badge-fill"></i>
                </div>
                <h3>Saul Yael De La Cruz Cruz</h3>
                <p>Desarrollador</p>
            </div>

            <div class="team-card animate-on-scroll" style="animation-delay: 0.2s;">
                <div class="team-avatar">
                    <i class="bi bi-person-badge-fill"></i>
                </div>
                <h3>Juan De Jesús Gómez Sánchez</h3>
                <p>Desarrollador</p>
            </div>

            <div class="team-card animate-on-scroll" style="animation-delay: 0.3s;">
                <div class="team-avatar">
                    <i class="bi bi-person-badge-fill"></i>
                </div>
                <h3>Jehovani Santiago Sánchez</h3>
                <p>Desarrollador Principal</p>
            </div>
        </div>
    </div>
</section>

<style>
    .team-hero {
        position: relative;
        padding: 110px 5% 80px;
        min-height: 50vh;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background: var(--bg-base);
        text-align: center;
    }

    .team-hero-bg {
        position: absolute;
        inset: 0;
        z-index: 0;
    }

    .team-hero-gradient {
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse at 30% 50%, rgba(166,166,166,0.08) 0%, transparent 60%);
    }

    .team-hero-pattern {
        position: absolute;
        inset: 0;
        background-image:
            radial-gradient(circle at 20% 30%, rgba(166,166,166,0.04) 0%, transparent 50%),
            radial-gradient(circle at 80% 70%, rgba(166,166,166,0.03) 0%, transparent 50%);
    }

    .team-glow-orb {
        position: absolute;
        border-radius: 50%;
        filter: blur(80px);
        opacity: 0.12;
        animation: pulseGlowTeam 4s ease-in-out infinite;
    }

    .team-glow-orb.orb-1 {
        width: 360px;
        height: 360px;
        background: rgba(166,166,166,0.18);
        top: -90px;
        left: 15%;
    }

    .team-glow-orb.orb-2 {
        width: 300px;
        height: 300px;
        background: rgba(242,242,242,0.08);
        bottom: -60px;
        right: 18%;
        animation-delay: 1.5s;
    }

    @keyframes pulseGlowTeam {
        0%, 100% { transform: scale(1); opacity: 0.12; }
        50% { transform: scale(1.08); opacity: 0.2; }
    }

    .team-hero-content {
        position: relative;
        z-index: 1;
        max-width: 800px;
    }

    .team-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 8px 18px;
        background: rgba(166,166,166,0.06);
        border: 1px solid rgba(166,166,166,0.1);
        border-radius: 999px;
        font-size: 13px;
        color: var(--text-muted);
        margin-bottom: 20px;
    }

    .team-hero-title {
        font-size: clamp(2.5rem, 5vw, 4.4rem);
        line-height: 1.05;
        letter-spacing: -0.05em;
        font-weight: 900;
        font-family: 'Montserrat', sans-serif;
        margin: 0 0 16px;
    }

    .team-highlight {
        background: linear-gradient(135deg, var(--text-main), var(--primary));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .team-hero-desc {
        max-width: 700px;
        margin: 0 auto;
        color: var(--text-muted);
        font-size: 1.08rem;
        line-height: 1.7;
    }

    .team-section {
        padding: 20px 5% 100px;
    }

    .team-container {
        max-width: 1200px;
        margin: 0 auto;
    }

    .team-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 28px;
    }

    .team-card {
        background: rgba(26,26,26,0.7);
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 24px;
        padding: 28px 22px;
        text-align: center;
        transition: transform 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
        box-shadow: 0 18px 40px rgba(0,0,0,0.18);
    }

    .team-card:hover {
        transform: translateY(-8px);
        border-color: rgba(255,255,255,0.12);
        box-shadow: 0 24px 50px rgba(0,0,0,0.28);
    }

    .team-avatar {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        margin: 0 auto 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, rgba(255,255,255,0.12), rgba(166,166,166,0.14));
        border: 1px solid rgba(255,255,255,0.08);
        font-size: 38px;
        color: var(--text-main);
    }

    .team-card h3 {
        margin: 0 0 8px;
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--text-main);
        line-height: 1.4;
    }

    .team-card p {
        margin: 0;
        color: var(--text-muted);
        font-size: 0.96rem;
    }

    @media (max-width: 768px) {
        .team-hero {
            padding-top: 90px;
        }

        .team-card {
            padding: 24px 18px;
        }
    }
</style>

@endsection
