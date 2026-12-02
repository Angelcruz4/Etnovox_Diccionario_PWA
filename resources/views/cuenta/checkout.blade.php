{{-- resources/views/cuenta/checkout.blade.php --}}
@extends('layouts.base')
@section('title', 'Finalizar Compra | EtnoVox')
@section('contenido')
<div class="settings-wrapper" style="max-width: 600px;">
    <a href="{{ route('inicio') }}" class="btn-circle-back" aria-label="Volver">
        <i class="bi bi-arrow-left" aria-hidden="true"></i>
    </a>
    <h1 class="settings-title">Finalizar Compra</h1>

    {{-- ============================================
    NOTIFICACIONES
    ============================================ --}}
    @if (session('success'))
        <div class="auth-toast-error" style="background: #065f46; border-color: #34d399; color: #a7f3d0;">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
            <button class="toast-close" onclick="this.parentElement.remove();">&times;</button>
        </div>
    @endif

    @if (session('error'))
        <div class="auth-toast-error" style="background: #7f1d1d; border-color: #ef4444; color: #fca5a5;">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <span>{{ session('error') }}</span>
            <button class="toast-close" onclick="this.parentElement.remove();">&times;</button>
        </div>
    @endif

    @if (session('info'))
        <div class="auth-toast-error" style="background: #1e3a5f; border-color: #3b82f6; color: #93c5fd;">
            <i class="bi bi-info-circle-fill"></i>
            <span>{{ session('info') }}</span>
            <button class="toast-close" onclick="this.parentElement.remove();">&times;</button>
        </div>
    @endif

    @php
        $plan = $plan ?? \App\Models\Plan::where('slug', 'pro')->first();
        $user = Auth::user();
        $hasActiveSubscription = $user->hasActiveSubscription();
        $currentPlan = $user->getPlanAttribute();
        
        // ✅ VERIFICAR SI EL USUARIO YA TIENE EL MISMO PLAN
        $isSamePlan = $hasActiveSubscription && $currentPlan && $currentPlan->id === $plan->id;
    @endphp

    @if (!$plan || !$plan->is_active)
        <div class="auth-toast-error" style="background: #7f1d1d; border-color: #ef4444; color: #fca5a5;">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <span>Plan no disponible. Contacta al administrador.</span>
        </div>
    @else
        {{-- ============================================
        MENSAJE DE ADVERTENCIA - MISMO PLAN
        ============================================ --}}
        @if ($isSamePlan)
            <div style="background: rgba(248, 113, 113, 0.12); border: 1px solid rgba(248, 113, 113, 0.25); border-radius: 12px; padding: 16px 20px; margin-bottom: 24px; display: flex; align-items: flex-start; gap: 12px;">
                <i class="bi bi-x-circle-fill" style="color: #f87171; font-size: 24px; flex-shrink: 0; margin-top: 2px;"></i>
                <div>
                    <p style="color: var(--text-main); font-weight: 600; margin-bottom: 4px;">
                        Ya tienes una suscripción activa a <strong>{{ $currentPlan->name }}</strong>
                    </p>
                    <p style="color: var(--text-muted); font-size: 14px;">
                        No puedes contratar el mismo plan nuevamente.
                    </p>
                    @if ($currentPlan->expires_at)
                        <p style="color: var(--text-muted); font-size: 13px; margin-top: 4px;">
                            <i class="bi bi-calendar3"></i> Tu suscripción actual vence el: <strong>{{ $currentPlan->expires_at->format('d/m/Y') }}</strong>
                        </p>
                    @endif
                    <p style="color: var(--text-muted); font-size: 13px; margin-top: 4px;">
                        <i class="bi bi-arrow-left"></i> <a href="{{ route('inicio') }}#planes" style="color: var(--primary); text-decoration: underline;">Explora otros planes disponibles</a>
                    </p>
                </div>
            </div>
        @endif

        {{-- ============================================
        MENSAJE DE ADVERTENCIA - SUSCRIPCIÓN A OTRO PLAN
        ============================================ --}}
        @if ($hasActiveSubscription && !$isSamePlan)
            <div style="background: rgba(245, 158, 11, 0.12); border: 1px solid rgba(245, 158, 11, 0.25); border-radius: 12px; padding: 16px 20px; margin-bottom: 24px; display: flex; align-items: flex-start; gap: 12px;">
                <i class="bi bi-exclamation-triangle-fill" style="color: #fbbf24; font-size: 24px; flex-shrink: 0; margin-top: 2px;"></i>
                <div>
                    <p style="color: var(--text-main); font-weight: 600; margin-bottom: 4px;">
                        Ya tienes una suscripción activa a <strong>{{ $currentPlan->name }}</strong>
                    </p>
                    <p style="color: var(--text-muted); font-size: 14px;">
                        Al contratar <strong>{{ $plan->name }}</strong>, tu suscripción actual será <strong style="color: #f87171;">cancelada automáticamente</strong>.
                    </p>
                    <p style="color: var(--text-muted); font-size: 13px; margin-top: 4px;">
                        <i class="bi bi-info-circle"></i> No se realizarán reembolsos por el tiempo no utilizado.
                    </p>
                </div>
            </div>
        @endif

        {{-- ============================================
        TARJETA DEL PLAN
        ============================================ --}}
        <div class="subscription-card" style="margin-bottom: 32px;">
            <div class="sub-card-header" style="background: var(--bg-card); color: var(--text-main);">
                <h2 style="font-family: 'Montserrat', sans-serif; font-size: 20px;">{{ $plan->name }}</h2>
                <p style="color: var(--text-muted); margin-top: 4px;">
                    {{ $plan->description ?? '1 cuenta ' . $plan->name }}
                </p>
            </div>
            <div class="sub-card-body" style="background: var(--bg-card);">
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 8px 0;">
                    <span style="color: var(--text-muted);">Precio</span>
                    <span style="font-size: 20px; font-weight: bold; color: var(--text-main);">
                        ${{ number_format($plan->price, 2) }} MXN
                    </span>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border-top: 1px solid var(--border-color);">
                    <span style="color: var(--text-muted);">Total ahora</span>
                    <span style="font-size: 20px; font-weight: bold; color: var(--text-main);">
                        ${{ number_format($plan->price, 2) }} MXN
                    </span>
                </div>
                <ul style="list-style: none; padding: 0; margin-top: 16px; border-top: 1px solid var(--border-color); padding-top: 16px;">
                    <li style="color: var(--text-muted); font-size: 13px; padding: 4px 0;">
                        <i class="bi bi-check-circle" style="color: #4ade80;"></i>
                        @if ($plan->voice_limit == 0)
                            Voz a voz <strong>ilimitada</strong>
                        @else
                            {{ $plan->voice_limit }} traducciones de voz
                        @endif
                    </li>
                    <li style="color: var(--text-muted); font-size: 13px; padding: 4px 0;">
                        <i class="bi bi-check-circle" style="color: #4ade80;"></i>
                        @if ($plan->text_limit == 0)
                            Texto a texto <strong>ilimitado</strong>
                        @else
                            {{ $plan->text_limit }} traducciones de texto
                        @endif
                    </li>
                </ul>
            </div>
        </div>

        {{-- ============================================
        MÉTODO DE PAGO
        ============================================ --}}
        <h2 class="settings-title" style="font-size: 20px; margin-top: 32px;">Método de pago</h2>

        <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 12px; padding: 16px 20px; margin-bottom: 24px; display: flex; align-items: center; gap: 12px;">
            <input type="radio" checked disabled style="accent-color: var(--primary); width: 18px; height: 18px;">
            <span style="font-weight: 600; color: var(--text-main);">
                <i class="bi bi-paypal" style="color: #0070BA; font-size: 20px;"></i> PayPal
            </span>
            <span style="color: var(--text-muted); font-size: 13px; margin-left: auto;">Pago seguro</span>
        </div>

        {{-- ============================================
        TÉRMINOS Y BOTÓN
        ============================================ --}}
        {{-- <div class="checkbox-group" style="margin-bottom: 24px;">
            <input type="checkbox" id="terms-agree" style="accent-color: var(--primary); width: 18px; height: 18px; cursor: pointer;" 
                {{ $isSamePlan ? 'disabled' : '' }}>
            <label for="terms-agree" style="color: var(--text-muted); font-size: 14px; cursor: {{ $isSamePlan ? 'not-allowed' : 'pointer' }}; opacity: {{ $isSamePlan ? '0.6' : '1' }};">
                Acepto la recopilación de mi información financiera por parte de EtnoVox
            </label>
        </div> --}}

        <button type="button" id="btnPayPal" class="btn-auth-primary" 
                style="display: flex; align-items: center; justify-content: center; gap: 10px; width: 100%; {{ $isSamePlan ? 'opacity: 0.5; cursor: not-allowed; background: var(--border-color);' : '' }}"
                {{ $isSamePlan ? 'disabled' : '' }}>
            <i class="bi bi-paypal" style="font-size: 20px;"></i>
            @if ($isSamePlan)
                Ya tienes este plan
            @else
                Pagar ${{ number_format($plan->price, 2) }} MXN con PayPal
            @endif
        </button>

        @if ($isSamePlan)
            <p style="text-align: center; color: #f87171; font-size: 13px; margin-top: 8px;">
                <i class="bi bi-lock-fill"></i> No puedes contratar el mismo plan dos veces
            </p>
        @endif

        {{-- <p style="text-align: center; color: var(--text-muted); font-size: 12px; margin-top: 16px;">
            🔒 Pago seguro con PayPal. Sin compromiso, cancela cuando quieras.
        </p> --}}
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const btnPayPal = document.getElementById('btnPayPal');
    // const termsCheckbox = document.getElementById('terms-agree');

    if (btnPayPal && !btnPayPal.disabled) {
        btnPayPal.addEventListener('click', function() {
            // if (!termsCheckbox.checked) {
            //     alert('Debes aceptar los términos para continuar.');
            //     return;
            // }

            // ✅ Verificar si tiene suscripción activa a OTRO plan
            const hasActiveSubscription = {{ $hasActiveSubscription ? 'true' : 'false' }};
            const isSamePlan = {{ $isSamePlan ? 'true' : 'false' }};
            const currentPlanName = '{{ $currentPlan->name ?? '' }}';
            const newPlanName = '{{ $plan->name ?? '' }}';

            // ✅ Si es el mismo plan, NO debería llegar aquí, pero por seguridad
            if (isSamePlan) {
                alert('Ya tienes una suscripción activa a este plan. No puedes contratarlo nuevamente.');
                return;
            }

            if (hasActiveSubscription) {
                const confirmMessage = '⚠️ Ya tienes una suscripción activa a "' + currentPlanName + '".\n\n' +
                    'Al contratar "' + newPlanName + '", tu suscripción actual será CANCELADA automáticamente.\n\n' +
                    '¿Deseas continuar?';
                
                if (!confirm(confirmMessage)) {
                    return;
                }
            }

            // Mostrar loading
            this.disabled = true;
            this.innerHTML = '<i class="bi bi-hourglass-split"></i> Procesando...';

            const planId = {{ $plan->id ?? 0 }};

            fetch('{{ route('paypal.create') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    plan_id: planId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.approval_link) {
                    window.location.href = data.approval_link;
                } else {
                    if (data.already_subscribed) {
                        let errorMsg = '⚠️ Ya tienes una suscripción activa a "' + data.plan_name + '".\n\n';
                        if (data.expires_at) {
                            errorMsg += 'Tu suscripción actual vence el: ' + data.expires_at + '\n\n';
                        }
                        errorMsg += 'No puedes contratar el mismo plan nuevamente.';
                        alert(errorMsg);
                    } else {
                        alert('Error: ' + (data.error || 'Error desconocido'));
                    }
                    this.disabled = false;
                    this.innerHTML = '<i class="bi bi-paypal"></i> Pagar ${{ number_format($plan->price ?? 69, 2) }} MXN con PayPal';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Hubo un error al procesar el pago.');
                this.disabled = false;
                this.innerHTML = '<i class="bi bi-paypal"></i> Pagar ${{ number_format($plan->price ?? 69, 2) }} MXN con PayPal';
            });
        });
    }
});
</script>

<style>
    .subscription-card {
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid var(--border-color);
    }

    .sub-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid var(--border-color);
    }

    .sub-card-body {
        padding: 20px 24px;
    }

    .checkbox-group {
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .checkbox-group input[type="checkbox"] {
        margin-top: 2px;
    }

    .auth-toast-error {
        padding: 14px 20px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 24px;
        width: 100%;
        font-weight: 500;
        font-size: 14px;
        position: relative;
        border: 1px solid;
    }

    .auth-toast-error i {
        font-size: 18px;
        flex-shrink: 0;
    }

    .toast-close {
        background: none;
        border: none;
        color: inherit;
        font-size: 22px;
        cursor: pointer;
        margin-left: auto;
        padding: 0 4px;
        line-height: 1;
    }

    .toast-close:hover {
        color: #ffffff;
    }

    .btn-auth-primary:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        background: var(--border-color);
        transform: none !important;
    }
</style>
@endsection