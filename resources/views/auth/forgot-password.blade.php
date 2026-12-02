<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">
    <title>Restablecer contraseña | EtnoVox</title>
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <script src="{{ asset('js/register-sw.js') }}" defer></script>
    <!-- Importación de fuentes -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@700;800;900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="auth-body">

    <!-- Flecha para regresar al login -->
    <a href="{{ route('login') }}" class="btn-back">
        <span>&larr;</span> Volver al inicio de sesión
    </a>

    <div class="auth-container">
        <!-- Logotipo -->
        <img src="{{ asset('img/Icono_Aplicacion.png') }}" alt="Logotipo EtnoVox" class="auth-logo-img">

        <h1 class="auth-title">¿Olvidaste tu contraseña?</h1>

        {{-- Mensaje de instrucción --}}
        <p style="color: var(--text-muted); text-align: center; margin-bottom: 32px; font-size: 14px; line-height: 1.6;">
            No te preocupes. Ingresa tu correo electrónico y te enviaremos un enlace para restablecer tu contraseña.
        </p>

        {{-- NOTIFICACIONES --}}
        @if (session('status'))
            <div class="alert alert-success alert-dismissible" role="alert" style="margin-bottom: 24px;">
                <div class="alert-content">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>{{ session('status') }}</span>
                </div>
                <button type="button" class="alert-close" onclick="this.parentElement.remove()">
                    <i class="bi bi-x"></i>
                </button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error alert-dismissible" role="alert" style="margin-bottom: 24px;">
                <div class="alert-content">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
                <button type="button" class="alert-close" onclick="this.parentElement.remove()">
                    <i class="bi bi-x"></i>
                </button>
            </div>
        @endif

        {{-- FORMULARIO --}}
        <form method="POST" action="{{ route('password.email') }}" class="auth-form" id="resetForm">
            @csrf

            {{-- CAMPO: EMAIL --}}
            <div class="input-group">
                <label for="email">Correo electrónico</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="email"
                    placeholder="nombre@dominio.com"
                    class="@error('email') is-invalid @enderror"
                >
                @error('email')
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- BOTÓN ENVIAR --}}
            <button type="submit" class="btn btn-auth-primary" id="submitButton">
                <span id="submitText">ENVIAR ENLACE DE RESTABLECIMIENTO</span>
            </button>
        </form>

        {{-- DIVISOR --}}
        <div class="auth-divider">
            <span>o</span>
        </div>

        {{-- ENLACE PARA VOLVER AL LOGIN --}}
        {{-- <div style="width: 100%; text-align: center; margin-top: 8px;">
            <a href="{{ route('login') }}" style="color: var(--text-muted); text-decoration: none; font-weight: 600; font-size: 14px; transition: color 0.2s ease;">
                <i class="bi bi-arrow-left"></i> Volver al inicio de sesión
            </a>
        </div> --}}

        {{-- PIE DE PÁGINA --}}
        <div class="auth-footer" style="margin-top: 32px; border-bottom: none;">
            <p>¿No tienes cuenta?</p>
            <a href="{{ route('register') }}">Regístrate</a>
        </div>

        <div class="auth-terms">
            <p>Este sitio está protegido por reCAPTCHA y se aplican la <a href="#">Política de Privacidad</a> y
                los <a href="#">Términos de Servicio</a> de Google.</p>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // =============================================
            // 1. VALIDACIÓN EN TIEMPO REAL PARA EL CAMPO EMAIL
            // =============================================
            const emailInput = document.getElementById('email');

            if (emailInput) {
                emailInput.addEventListener('blur', function() {
                    const email = this.value.trim();
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                    // Remover errores de cliente anteriores
                    const oldClientError = this.closest('.input-group').querySelector('.client-error');
                    if (oldClientError) oldClientError.remove();

                    if (email && !emailRegex.test(email)) {
                        // Si hay un mensaje de error de Laravel, no lo sobrescribimos
                        if (!this.closest('.input-group').querySelector('.error-message:not(.client-error)')) {
                            const errorDiv = document.createElement('div');
                            errorDiv.className = 'error-message client-error';
                            errorDiv.innerHTML =
                                '<i class="fas fa-exclamation-circle"></i> Por favor, ingresa un correo electrónico válido';
                            this.closest('.input-group').appendChild(errorDiv);
                        }
                    }
                });

                // Limpiar error al escribir
                emailInput.addEventListener('input', function() {
                    const clientError = this.closest('.input-group').querySelector('.client-error');
                    if (clientError) clientError.remove();
                });
            }

            // =============================================
            // 2. MANEJO DEL ENVÍO DEL FORMULARIO
            // =============================================
            const resetForm = document.getElementById('resetForm');
            const submitButton = document.getElementById('submitButton');
            const submitText = document.getElementById('submitText');

            if (resetForm) {
                resetForm.addEventListener('submit', function(e) {
                    // --- Validación básica antes de enviar ---
                    const email = emailInput.value.trim();
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                    // Remover errores de cliente anteriores
                    const oldClientError = emailInput.closest('.input-group').querySelector('.client-error');
                    if (oldClientError) oldClientError.remove();

                    if (!email) {
                        e.preventDefault();
                        const errorDiv = document.createElement('div');
                        errorDiv.className = 'error-message client-error';
                        errorDiv.innerHTML =
                            '<i class="fas fa-exclamation-circle"></i> El correo electrónico es obligatorio';
                        emailInput.closest('.input-group').appendChild(errorDiv);
                        emailInput.focus();
                        return;
                    }

                    if (!emailRegex.test(email)) {
                        e.preventDefault();
                        const errorDiv = document.createElement('div');
                        errorDiv.className = 'error-message client-error';
                        errorDiv.innerHTML =
                            '<i class="fas fa-exclamation-circle"></i> Por favor, ingresa un correo electrónico válido';
                        emailInput.closest('.input-group').appendChild(errorDiv);
                        emailInput.focus();
                        return;
                    }

                    // --- Si todo está bien, mostrar estado de carga ---
                    submitButton.classList.add('loading');
                    submitText.textContent = 'ENVIANDO...';
                });
            }

            // Si hay errores del servidor, restaurar el botón
            @if ($errors->any())
                submitButton.classList.remove('loading');
                submitText.textContent = 'ENVIAR ENLACE DE RESTABLECIMIENTO';
            @endif

            // =============================================
            // 3. ENFOCAR EL CAMPO DE EMAIL SI ESTÁ VACÍO
            // =============================================
            if (emailInput && !emailInput.value) {
                emailInput.focus();
            }

            // =============================================
            // 4. CERRAR ALERTAS AUTOMÁTICAMENTE (opcional)
            // =============================================
            document.querySelectorAll('.alert').forEach(function(alert) {
                setTimeout(function() {
                    if (alert.parentNode) {
                        alert.style.opacity = '0';
                        alert.style.transition = 'opacity 0.5s ease';
                        setTimeout(function() {
                            if (alert.parentNode) alert.remove();
                        }, 500);
                    }
                }, 6000);
            });
        });
    </script>
</body>
</html>