@extends('layouts.base')
@section('title', 'Administrar cuenta | EtnoVox')
@section('contenido')

    <div class="account-wrapper-modern">
        @if (Auth::user()->isSuspended())
            <div class="account-suspended-banner">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span>Tu cuenta ha sido suspendida. Contacta al administrador para más información.</span>
            </div>
        @else
            {{-- ============================================
        HEADER DE CUENTA
        ============================================ --}}
            <div class="account-header-modern">
                <div class="account-header-left">
                    <div class="account-avatar-modern">
                        @if (Auth::user()->avatar)
                            <img src="{{ Auth::user()->avatar }}" alt="Avatar">
                        @else
                            <span class="account-avatar-initials">{{ Auth::user()->initials }}</span>
                        @endif
                    </div>
                    <div class="account-header-info">
                        <h1 class="account-title-modern">Administrar cuenta</h1>
                        <p class="account-subtitle-modern">{{ Auth::user()->name }} · {{ Auth::user()->email }}</p>
                    </div>
                </div>
                <div class="account-header-right">
                    <span class="account-badge-plan">
                        @php
                            $subscription = Auth::user()->subscription;
                            if ($subscription) {
                                $planName = $subscription->plan->name;
                                $isPro = true;
                            } else {
                                $freemium = \App\Models\Plan::where('slug', 'freemium')->first();
                                if (!$freemium) {
                                    $freemium = \App\Models\Plan::where('price', 0)->first();
                                }
                                $planName = $freemium ? $freemium->name : 'Freemium';
                                $isPro = false;
                            }
                        @endphp
                        <i class="bi {{ $isPro ? 'bi-star-fill' : 'bi-box' }}"></i>
                        <span>Plan {{ $planName }}</span>
                    </span>
                </div>
            </div>

            {{-- ============================================
        SECCIÓN: TU PLAN
        ============================================ --}}
            <section class="account-section-modern">
                <div class="account-section-header">
                    <i class="bi bi-rocket-takeoff"></i>
                    <h2>Tu plan</h2>
                    <span class="account-section-badge">Actual</span>
                </div>
                <div class="account-plan-card">
                    <div class="account-plan-info">
                        <div class="account-plan-icon {{ $isPro ? 'plan-pro-icon' : 'plan-free-icon' }}">
                            @if ($isPro)
                                <i class="bi bi-star-fill"></i>
                            @else
                                <i class="bi bi-box"></i>
                            @endif
                        </div>
                        <div>
                            <span class="account-plan-name">{{ $planName }}</span>
                            <span class="account-plan-status {{ $isPro ? 'status-active' : 'status-free' }}">
                                @if ($isPro)
                                    <i class="bi bi-check-circle-fill"></i> Activo
                                @else
                                    <i class="bi bi-clock"></i> Gratuito
                                @endif
                            </span>
                        </div>
                    </div>
                    <a href="{{ route('inicio') }}#planes" class="account-plan-action">
                        <i class="bi bi-arrow-right"></i>
                        Explorar planes
                    </a>
                </div>
            </section>

            {{-- ============================================
        SECCIÓN: CUENTA
        ============================================ --}}
            <section class="account-section-modern">
                <div class="account-section-header">
                    <i class="bi bi-person-circle"></i>
                    <h2>Cuenta</h2>
                </div>
                <div class="account-items-grid">
                    <a href="{{ route('profile.edit') }}" class="account-item-modern">
                        <div class="account-item-icon">
                            <i class="bi bi-pencil-square"></i>
                        </div>
                        <div class="account-item-content">
                            <span class="account-item-title">Editar información personal</span>
                            <span class="account-item-desc">Actualiza tus datos personales</span>
                        </div>
                        <i class="bi bi-chevron-right account-item-arrow"></i>
                    </a>
                    <a href="{{ route('admin_suscripcion') }}" class="account-item-modern">
                        <div class="account-item-icon"
                            style="background: rgba(96, 165, 250, 0.08); border-color: rgba(96, 165, 250, 0.12);">
                            <i class="bi bi-credit-card-2-front" style="color: #60a5fa;"></i>
                        </div>
                        <div class="account-item-content">
                            <span class="account-item-title">Administrar tu suscripción</span>
                            <span class="account-item-desc">Gestiona tu plan y pagos</span>
                        </div>
                        <i class="bi bi-chevron-right account-item-arrow"></i>
                    </a>
                </div>
            </section>

            {{-- ============================================
        SECCIÓN: PAGO
        ============================================ --}}
            <section class="account-section-modern">
                <div class="account-section-header">
                    <i class="bi bi-cash-stack"></i>
                    <h2>Pago</h2>
                </div>
                <div class="account-items-grid">
                    <a href="{{ route('payment.historial') }}" class="account-item-modern">
                        <div class="account-item-icon"
                            style="background: rgba(52, 211, 153, 0.08); border-color: rgba(52, 211, 153, 0.12);">
                            <i class="bi bi-receipt" style="color: #34d399;"></i>
                        </div>
                        <div class="account-item-content">
                            <span class="account-item-title">Historial de pagos</span>
                            <span class="account-item-desc">Consulta todas tus transacciones</span>
                        </div>
                        <i class="bi bi-chevron-right account-item-arrow"></i>
                    </a>
                </div>
            </section>

            {{-- ============================================
        SECCIÓN: AYUDA
        ============================================ --}}
            <section class="account-section-modern">
                <div class="account-section-header">
                    <i class="bi bi-question-circle"></i>
                    <h2>Ayuda</h2>
                </div>
                <div class="account-items-grid">
                    <a href="{{ route('ayuda') }}" class="account-item-modern">
                        <div class="account-item-icon"
                            style="background: rgba(251, 191, 36, 0.08); border-color: rgba(251, 191, 36, 0.12);">
                            <i class="bi bi-question-circle" style="color: #fbbf24;"></i>
                        </div>
                        <div class="account-item-content">
                            <span class="account-item-title">Centro de ayuda de EtnoVox</span>
                            <span class="account-item-desc">Preguntas frecuentes y soporte</span>
                        </div>
                        <i class="bi bi-chevron-right account-item-arrow"></i>
                    </a>
                </div>
            </section>

        @endif
    </div>

    {{-- ============================================
ESTILOS EXCLUSIVOS
============================================ --}}
    <style>
        /* ============================================
        ACCOUNT WRAPPER MODERNO
        ============================================ */
        .account-wrapper-modern {
            max-width: 750px;
            margin: 40px auto 60px;
            padding: 0 20px;
        }

        /* ============================================
        SUSPENDED BANNER
        ============================================ */
        .account-suspended-banner {
            background: rgba(248, 113, 113, 0.08);
            border: 1px solid rgba(248, 113, 113, 0.15);
            border-radius: 12px;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #f87171;
            font-weight: 500;
            font-size: 14px;
            margin-bottom: 24px;
        }

        .account-suspended-banner i {
            font-size: 20px;
            flex-shrink: 0;
        }

        /* ============================================
        HEADER DE CUENTA
        ============================================ */
        .account-header-modern {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 32px;
            padding-bottom: 24px;
            border-bottom: 1px solid var(--border-color);
        }

        .account-header-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .account-avatar-modern {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: var(--primary);
            color: var(--bg-base);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 20px;
            text-transform: uppercase;
            overflow: hidden;
            flex-shrink: 0;
            font-family: 'Montserrat', sans-serif;
            transition: transform 0.3s ease;
        }

        .account-avatar-modern:hover {
            transform: scale(1.05);
        }

        .account-avatar-modern img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .account-avatar-initials {
            font-weight: 700;
            font-size: 20px;
            font-family: 'Montserrat', sans-serif;
        }

        .account-title-modern {
            font-size: 24px;
            font-weight: 800;
            font-family: 'Montserrat', sans-serif;
            color: var(--text-main);
            margin: 0;
            letter-spacing: -0.5px;
        }

        .account-subtitle-modern {
            font-size: 14px;
            color: var(--text-muted);
            margin: 0;
        }

        .account-header-right {
            display: flex;
            align-items: center;
        }

        .account-badge-plan {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 16px;
            background: rgba(166, 166, 166, 0.06);
            border: 1px solid rgba(166, 166, 166, 0.08);
            border-radius: 100px;
            font-size: 13px;
            font-weight: 500;
            color: var(--text-muted);
        }

        .account-badge-plan i {
            font-size: 14px;
            color: var(--primary);
        }

        /* ============================================
        SECCIÓN DE CUENTA
        ============================================ */
        .account-section-modern {
            margin-bottom: 32px;
        }

        .account-section-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 16px;
        }

        .account-section-header i {
            font-size: 18px;
            color: var(--primary);
        }

        .account-section-header h2 {
            font-size: 18px;
            font-weight: 700;
            font-family: 'Montserrat', sans-serif;
            color: var(--text-main);
            margin: 0;
            letter-spacing: -0.3px;
        }

        .account-section-badge {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 2px 12px;
            border-radius: 100px;
            background: rgba(52, 211, 153, 0.12);
            color: #34d399;
            border: 1px solid rgba(52, 211, 153, 0.12);
            margin-left: auto;
        }

        /* ============================================
        PLAN CARD
        ============================================ */
        .account-plan-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 14px;
            padding: 20px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            transition: all 0.3s ease;
        }

        .account-plan-card:hover {
            border-color: var(--text-muted);
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
        }

        .account-plan-info {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .account-plan-icon {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .plan-pro-icon {
            background: rgba(52, 211, 153, 0.12);
            color: #34d399;
            border: 1px solid rgba(52, 211, 153, 0.12);
        }

        .plan-free-icon {
            background: rgba(96, 165, 250, 0.12);
            color: #60a5fa;
            border: 1px solid rgba(96, 165, 250, 0.12);
        }

        .account-plan-name {
            display: block;
            font-size: 16px;
            font-weight: 700;
            color: var(--text-main);
            font-family: 'Montserrat', sans-serif;
        }

        .account-plan-status {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-active {
            color: #34d399;
        }

        .status-free {
            color: #60a5fa;
        }

        .account-plan-action {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 18px;
            background: transparent;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            color: var(--text-muted);
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .account-plan-action:hover {
            border-color: var(--text-main);
            color: var(--text-main);
            background: rgba(255, 255, 255, 0.03);
            transform: translateY(-2px);
        }

        .account-plan-action i {
            font-size: 14px;
            transition: transform 0.3s ease;
        }

        .account-plan-action:hover i {
            transform: translateX(3px);
        }

        /* ============================================
        ITEMS GRID
        ============================================ */
        .account-items-grid {
            display: flex;
            flex-direction: column;
            gap: 4px;
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 14px;
            overflow: hidden;
        }

        .account-item-modern {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 20px;
            text-decoration: none;
            color: var(--text-main);
            transition: all 0.2s ease;
            border-bottom: 1px solid rgba(255, 255, 255, 0.04);
            cursor: pointer;
        }

        .account-item-modern:last-child {
            border-bottom: none;
        }

        .account-item-modern:hover {
            background: rgba(255, 255, 255, 0.03);
            transform: translateX(4px);
        }

        .account-item-icon {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: rgba(166, 166, 166, 0.06);
            border: 1px solid rgba(166, 166, 166, 0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            color: var(--primary);
            flex-shrink: 0;
            transition: all 0.3s ease;
        }

        .account-item-modern:hover .account-item-icon {
            transform: scale(1.05);
        }

        .account-item-content {
            flex: 1;
        }

        .account-item-title {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-main);
        }

        .account-item-desc {
            display: block;
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 1px;
        }

        .account-item-arrow {
            font-size: 16px;
            color: var(--text-muted);
            transition: all 0.3s ease;
            flex-shrink: 0;
        }

        .account-item-modern:hover .account-item-arrow {
            transform: translateX(4px);
            color: var(--text-main);
        }

        /* ============================================
        LOGOUT SECTION
        ============================================ */
        .account-logout-section {
            margin-top: 40px;
            padding-top: 24px;
            border-top: 1px solid var(--border-color);
        }

        .account-logout-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 14px 20px;
            background: transparent;
            border: 1.5px solid rgba(248, 113, 113, 0.25);
            border-radius: 12px;
            color: #f87171;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Inter', sans-serif;
        }

        .account-logout-btn:hover {
            background: rgba(248, 113, 113, 0.06);
            border-color: #f87171;
            transform: translateY(-2px);
        }

        .account-logout-btn i {
            font-size: 18px;
        }

        /* ============================================
        RESPONSIVE
        ============================================ */
        @media (max-width: 768px) {
            .account-wrapper-modern {
                margin: 20px auto 40px;
                padding: 0 16px;
            }

            .account-header-modern {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            .account-title-modern {
                font-size: 20px;
            }

            .account-avatar-modern {
                width: 44px;
                height: 44px;
                font-size: 16px;
            }

            .account-header-right {
                width: 100%;
            }

            .account-badge-plan {
                width: 100%;
                justify-content: center;
                padding: 6px 12px;
            }

            .account-plan-card {
                flex-direction: column;
                align-items: stretch;
                text-align: center;
                padding: 16px 18px;
            }

            .account-plan-info {
                justify-content: center;
            }

            .account-plan-action {
                justify-content: center;
            }

            .account-item-modern {
                padding: 12px 16px;
            }

            .account-item-icon {
                width: 34px;
                height: 34px;
                font-size: 14px;
            }

            .account-item-title {
                font-size: 13px;
            }

            .account-item-desc {
                font-size: 11px;
            }
        }

        @media (max-width: 480px) {
            .account-wrapper-modern {
                margin: 12px auto 30px;
                padding: 0 12px;
            }

            .account-header-left {
                gap: 12px;
            }

            .account-avatar-modern {
                width: 38px;
                height: 38px;
                font-size: 14px;
            }

            .account-title-modern {
                font-size: 18px;
            }

            .account-subtitle-modern {
                font-size: 12px;
            }

            .account-plan-icon {
                width: 36px;
                height: 36px;
                font-size: 16px;
            }

            .account-plan-name {
                font-size: 14px;
            }

            .account-item-modern {
                padding: 10px 14px;
                gap: 10px;
            }

            .account-item-icon {
                width: 30px;
                height: 30px;
                font-size: 12px;
            }

            .account-item-title {
                font-size: 12px;
            }

            .account-item-desc {
                font-size: 10px;
            }

            .account-logout-btn {
                font-size: 14px;
                padding: 12px 16px;
            }

            .account-section-header h2 {
                font-size: 16px;
            }
        }
    </style>

@endsection
