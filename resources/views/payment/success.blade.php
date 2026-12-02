{{-- resources/views/payment/success.blade.php --}}
@extends('layouts.base')
@section('title', 'Pago Exitoso | EtnoVox')
@section('contenido')
<div class="settings-wrapper" style="max-width: 600px;">
    <div style="text-align: center; padding: 40px 20px;">
        <div style="font-size: 60px; margin-bottom: 20px;">
            <i class="bi bi-check-circle-fill" style="color: #4ade80;"></i>
        </div>
        <h1 style="font-family: 'Montserrat', sans-serif; font-size: 28px; margin-bottom: 12px; color: var(--text-main);">
            ¡Pago exitoso!
        </h1>
        <p style="color: var(--text-muted); font-size: 16px; margin-bottom: 24px; max-width: 450px; margin-left: auto; margin-right: auto;">
            {{ session('success') ?? '¡Suscripción activada exitosamente!' }}
        </p>

        {{-- ✅ DATOS DEL PLAN DINÁMICOS --}}
        @php
            $subscriptionData = session('subscription_data');
        @endphp

        @if($subscriptionData)
            <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 12px; padding: 20px 24px; margin-bottom: 24px; text-align: left;">
                {{-- Nombre del plan --}}
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px; padding-bottom: 12px; border-bottom: 1px solid var(--border-color);">
                    <i class="bi bi-star-fill" style="color: #fbbf24; font-size: 18px;"></i>
                    <strong style="color: var(--text-main); font-size: 18px;">Plan {{ $subscriptionData['plan_name'] }}</strong>
                    <span style="margin-left: auto; background: rgba(52, 211, 153, 0.15); color: #34d399; padding: 2px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; border: 1px solid rgba(52, 211, 153, 0.2);">
                        <i class="bi bi-check-circle-fill" style="font-size: 11px;"></i> Activo
                    </span>
                </div>

                {{-- Precio --}}
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 4px;">
                    <i class="bi bi-credit-card" style="color: #60a5fa; font-size: 16px;"></i>
                    <span style="color: var(--text-muted); font-size: 14px;">Costo:</span>
                    <strong style="color: var(--text-main); font-size: 16px;">${{ number_format($subscriptionData['plan_price'], 2) }} MXN</strong>
                    <span style="color: var(--text-muted); font-size: 13px;">/ mes</span>
                </div>

                {{-- Descripción --}}
                @if($subscriptionData['plan_description'])
                    <div style="display: flex; align-items: flex-start; gap: 10px; margin-top: 8px; padding-top: 8px; border-top: 1px solid var(--border-color);">
                        <i class="bi bi-info-circle" style="color: #60a5fa; font-size: 16px; margin-top: 2px;"></i>
                        <span style="color: var(--text-muted); font-size: 14px;">{{ $subscriptionData['plan_description'] }}</span>
                    </div>
                @endif

                {{-- Límites --}}
                <div style="margin-top: 12px; padding-top: 12px; border-top: 1px solid var(--border-color);">

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                            <div style="background: var(--bg-base); border-radius: 8px; padding: 10px 14px; border: 1px solid var(--border-color);">
                                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 2px;">
                                    <i class="bi bi-mic" style="color: var(--text-muted); font-size: 14px;"></i>
                                    <span style="color: var(--text-muted); font-size: 12px;">Traducciones de Voz</span>
                                </div>
                                <span style="color: var(--text-main); font-size: 16px; font-weight: 600;">
                                    @if($subscriptionData['voice_limit'] == 0)
                                        <span style="color: #34d399;">Ilimitado</span>
                                    @else
                                        {{ $subscriptionData['voice_limit'] }}
                                    @endif
                                </span>
                            </div>
                            <div style="background: var(--bg-base); border-radius: 8px; padding: 10px 14px; border: 1px solid var(--border-color);">
                                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 2px;">
                                    <i class="bi bi-pencil" style="color: var(--text-muted); font-size: 14px;"></i>
                                    <span style="color: var(--text-muted); font-size: 12px;">Traducciones de Texto</span>
                                </div>
                                <span style="color: var(--text-main); font-size: 16px; font-weight: 600;">
                                    @if($subscriptionData['text_limit'] == 0)
                                        <span style="color: #34d399;">Ilimitado</span>
                                    @else
                                        {{ $subscriptionData['text_limit'] }}
                                    @endif
                                </span>
                            </div>
                        </div>
                </div>

                {{-- Próximo cobro --}}
                @if(isset($subscriptionData['expires_at']))
                    <div style="display: flex; align-items: center; gap: 10px; margin-top: 12px; padding-top: 12px; border-top: 1px solid var(--border-color);">
                        <i class="bi bi-calendar3" style="color: var(--text-muted); font-size: 16px;"></i>
                        <span style="color: var(--text-muted); font-size: 13px;">Vencimiento:</span>
                        <strong style="color: var(--text-main); font-size: 14px;">{{ $subscriptionData['expires_at']->format('d/m/Y') }}</strong>
                    </div>
                @endif
            </div>
        @else
            {{-- Fallback si no hay datos del plan --}}
            <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 12px; padding: 20px 24px; margin-bottom: 24px; text-align: left;">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                    <i class="bi bi-star-fill" style="color: #fbbf24; font-size: 18px;"></i>
                    <strong style="color: var(--text-main); font-size: 18px;">Plan activo</strong>
                </div>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <i class="bi bi-infinity" style="color: #34d399; font-size: 18px;"></i>
                    <span style="color: #34d399; font-weight: 600; font-size: 14px;">Acceso ilimitado a todas las funcionalidades</span>
                </div>
            </div>
        @endif

        {{-- Botones de acción --}}
        <div style="display: flex; flex-direction: column; gap: 12px; align-items: center;">
            <a href="{{ route('inicio') }}" class="btn-auth-primary" style="display: inline-block; width: auto; padding: 12px 32px; text-decoration: none;">
                <i class="bi bi-arrow-left"></i> Volver al inicio
            </a>
        </div>
    </div>
</div>

<style>
    .settings-wrapper {
        max-width: 600px;
        margin: 40px auto;
        padding: 0 20px;
    }
</style>
@endsection