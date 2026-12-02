@extends('layouts.base')
@section('title', 'Cambiar Contraseña | EtnoVox')
@section('contenido')
    <div class="settings-wrapper">
        <a href="{{ route('admin_cuenta') }}" class="btn-circle-back" aria-label="Volver a cuenta"><i class="bi bi-arrow-left"
                aria-hidden="true"></i></a>
        <h1 class="settings-title">Cambiar la contraseña</h1>

        <form class="auth-form settings-form">
            <div class="input-group">
                <label>Contraseña actual</label>
                <input type="password" id="current-password-input" required>
            </div>

            <div class="input-group">
                <label>Nueva contraseña</label>
                <input type="password" id="new-password-input" required>
            </div>

            <p style="font-size: 14px; font-weight: bold; margin-bottom: 8px;">La contraseña debe tener al menos</p>
            <ul class="checklist">
                <li id="req-letter-new">1 letra</li>
                <li id="req-number-new">1 número o carácter especial</li>
                <li id="req-length-new">10 caracteres</li>
            </ul>

            <div class="input-group" style="margin-top: 24px;">
                <label>Repetir nueva contraseña</label>
                <input type="password" id="confirm-password-input" required>
            </div>

            <div class="settings-actions">
                <a href="{{ route('admin_cuenta') }}" class="btn-text">Cancelar</a>
                <button type="button" id="btn-save-password" class="btn btn-auth-primary">Establecer nueva
                    contraseña</button>
            </div>
        </form>
    </div>
@endsection
