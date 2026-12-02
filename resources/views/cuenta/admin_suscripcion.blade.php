@extends('layouts.base')
@section('title', 'Administrar Suscripción | EtnoVox')
@section('contenido')
    <div class="settings-wrapper">
        <a href="{{ route('admin_cuenta') }}" class="btn-circle-back" aria-label="Volver a cuenta">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
        </a>
        <h1 class="settings-title">Administra tu suscripción</h1>

        {{-- NOTIFICACIONES --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible" role="alert">
                <div class="alert-content">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" class="alert-close" onclick="this.parentElement.remove()">
                    <i class="bi bi-x"></i>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error alert-dismissible" role="alert">
                <div class="alert-content">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <span>{{ session('error') }}</span>
                </div>
                <button type="button" class="alert-close" onclick="this.parentElement.remove()">
                    <i class="bi bi-x"></i>
                </button>
            </div>
        @endif

        @php
            $user = Auth::user();
            $currentPlan = $user->getPlanAttribute();
            $hasSubscription = $user->hasActiveSubscription();

            // ✅ Obtener los límites REALES desde translation_usage
            $voiceUsage = $user->translationUsage()->where('type', 'voice')->first();
            $textUsage = $user->translationUsage()->where('type', 'text')->first();

            $voiceLimit = $voiceUsage->limit ?? 0;
            $voiceUsed = $voiceUsage->used ?? 0;
            $textLimit = $textUsage->limit ?? 0;
            $textUsed = $textUsage->used ?? 0;
        @endphp

        {{-- Tarjeta del plan actual --}}
        <div class="subscription-card-admin">
            {{-- Badge --}}
            <div class="plan-badge">
                @if ($currentPlan->price == 0)
                    <span class="badge-free">Gratuito</span>
                @else
                    <span class="badge-pro">Activo</span>
                @endif
            </div>

            {{-- Información del plan --}}
            <div class="plan-content">
                <h2 class="plan-name">{{ $currentPlan->name }}</h2>
                <p class="plan-description">{{ $currentPlan->description ?? 'Sin descripción' }}</p>

                <div class="plan-price-box">
                    @if ($currentPlan->price == 0)
                        <span class="plan-price-free">Gratuito</span>
                    @else
                        <span class="plan-price-amount">${{ number_format($currentPlan->price, 2) }}</span>
                        <span class="plan-price-period">/ mes</span>
                    @endif
                </div>

                {{-- Características del plan (DESDE translation_usage) --}}
                <div class="plan-features-list">
                    <div class="feature-item">
                        <i class="bi bi-mic"></i>
                        <span>
                            @if ($voiceLimit == 0)
                                <span class="feature-unlimited">Ilimitado</span>
                            @else
                                {{ $voiceUsed }} / {{ $voiceLimit }} traducciones de voz
                            @endif
                        </span>
                    </div>
                    <div class="feature-item">
                        <i class="bi bi-pencil"></i>
                        <span>
                            @if ($textLimit == 0)
                                <span class="feature-unlimited">Ilimitado</span>
                            @else
                                {{ $textUsed }} / {{ $textLimit }} traducciones de texto
                            @endif
                        </span>
                    </div>
                </div>

                {{-- Barra de progreso (opcional) --}}
                @if ($voiceLimit > 0)
                    <div style="margin-bottom: 8px;">
                        <div
                            style="display: flex; justify-content: space-between; font-size: 12px; color: var(--text-muted);">
                            <span>Voz</span>
                            <span>{{ round(($voiceUsed / $voiceLimit) * 100) }}%</span>
                        </div>
                        <div
                            style="width: 100%; height: 4px; background: var(--bg-base); border-radius: 2px; overflow: hidden;">
                            <div
                                style="height: 100%; width: {{ min(100, ($voiceUsed / $voiceLimit) * 100) }}%; background: {{ $voiceUsed / $voiceLimit > 0.8 ? '#f87171' : '#4ade80' }}; border-radius: 2px;">
                            </div>
                        </div>
                    </div>
                @endif

                @if ($textLimit > 0)
                    <div style="margin-bottom: 8px;">
                        <div
                            style="display: flex; justify-content: space-between; font-size: 12px; color: var(--text-muted);">
                            <span>Texto</span>
                            <span>{{ round(($textUsed / $textLimit) * 100) }}%</span>
                        </div>
                        <div
                            style="width: 100%; height: 4px; background: var(--bg-base); border-radius: 2px; overflow: hidden;">
                            <div
                                style="height: 100%; width: {{ min(100, ($textUsed / $textLimit) * 100) }}%; background: {{ $textUsed / $textLimit > 0.8 ? '#f87171' : '#4ade80' }}; border-radius: 2px;">
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Estado de la suscripción --}}
                <div class="plan-status">
                    @if ($hasSubscription)
                        <span class="status-chip status-active">
                            <i class="bi bi-check-circle-fill"></i> Suscripción activa
                        </span>
                        @if ($user->subscription->expires_at)
                            <span class="status-chip status-info">
                                <i class="bi bi-calendar3"></i>
                                Vence: {{ $user->subscription->expires_at->format('d/m/Y') }}
                            </span>
                        @endif
                    @else
                        <span class="status-chip status-trial">
                            <i class="bi bi-clock"></i> Sin suscripción activa
                        </span>
                    @endif
                </div>

                {{-- Acciones --}}
                <div class="plan-actions">
                    @if ($hasSubscription)
                        {{-- Si tiene suscripción activa, mostrar botón de cancelar --}}
                        <form method="POST" action="{{ route('payment.cancel.subscription') }}"
                            onsubmit="return confirm('¿Estás seguro de cancelar tu suscripción? Perderás acceso a las funcionalidades del plan.');"
                            style="width: 100%;">
                            @csrf
                            <button type="submit" class="btn-delete-plan" style="width: 100%;">
                                <i class="bi bi-x-circle"></i> Cancelar suscripción
                            </button>
                        </form>
                    @else
                        {{-- Si no tiene suscripción, mostrar botón para explorar planes --}}
                        <a href="{{ route('inicio') }}#planes" class="btn btn-outline"
                            style="width: 100%; text-align: center; border-radius: 8px;">
                            <i class="bi bi-search"></i> Explorar planes
                        </a>
                    @endif
                </div>
            </div>
        </div>

    </div>

@endsection
