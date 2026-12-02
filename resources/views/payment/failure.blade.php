{{-- resources/views/payment/failure.blade.php --}}
@extends('layouts.base')
@section('title', 'Pago Fallido | EtnoVox')
@section('contenido')
<div class="settings-wrapper" style="max-width: 600px;">
    <div style="text-align: center; padding: 40px 20px;">
        <div style="font-size: 60px; margin-bottom: 20px;">
            <i class="bi bi-x-circle-fill" style="color: #f87171;"></i>
        </div>
        <h1 style="font-family: 'Montserrat', sans-serif; font-size: 28px; margin-bottom: 12px; color: var(--text-main);">
            Pago fallido
        </h1>
        <p style="color: var(--text-muted); font-size: 16px; margin-bottom: 24px; max-width: 450px; margin-left: auto; margin-right: auto;">
            {{ $message ?? 'Hubo un problema con tu pago. Por favor, intenta nuevamente.' }}
        </p>
        <div style="display: flex; flex-direction: column; gap: 12px; align-items: center;">
            <a href="{{ route('inicio') }}#planes" class="btn-auth-primary" style="display: inline-block; width: auto; padding: 12px 32px; text-decoration: none;">
                <i class="bi bi-arrow-repeat"></i> Ver planes nuevamente
            </a>
        </div>
    </div>
</div>
@endsection