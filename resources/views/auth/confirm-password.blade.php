<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">
    <title>Confirmar contraseña | EtnoVox</title>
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

    <!-- Flecha para regresar -->
    <a href="{{ route('inicio') }}" class="btn-back">
        <span>&larr;</span> Volver al inicio
    </a>

    <div class="auth-container">
        <!-- Logotipo -->
        <img src="{{ asset('img/Icono_Aplicacion.png') }}" alt="Logotipo EtnoVox" class="auth-logo-img">

        <h1 class="auth-title">Confirmar contraseña</h1>

        <p style="color: var(--text-muted); text-align: center; margin-bottom: 32px; font-size: 14px; line-height: 1.6;">
            Esta es un área segura de la aplicación. Por favor, confirma tu contraseña antes de continuar.
        </p>

        {{-- NOTIFICACIONES DE ERROR --}}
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

        {{-- FORMULARIO --}}
        <form method="POST" action="{{ route('password.confirm') }}" class="auth-form" id="confirmForm">
            @csrf

            {{-- CAMPO: CONTRASEÑA --}}
            <div class="input-group">
                <label for="password">Contraseña</label>
                <div class="password-input-wrapper">
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Ingresa tu contraseña actual"
                        maxlength="30"
                        class="@error('password') is-invalid @enderror"
                    >
                    <button type="button" class="toggle-password" id="togglePassword" aria-label="Mostrar contraseña">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                @error('password')
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- BOTÓN CONFIRMAR --}}
            <button type="submit" class="btn btn-auth-primary" id="submitButton">
                <span id="submitText">CONFIRMAR</span>
            </button>
        </form>

        {{-- DIVISOR --}}
        <div class="auth-divider">
            <span>o</span>
        </div>

        {{-- ENLACE PARA VOLVER AL INICIO --}}
        <div style="width: 100%; text-align: center; margin-top: 8px;">
            <a href="{{ route('inicio') }}" style="color: var(--text-muted); text-decoration: none; font-weight: 600; font-size: 14px; transition: color 0.2s ease;">
                <i class="bi bi-arrow-left"></i> Volver al inicio
            </a>
        </div>

        {{-- PIE DE PÁGINA --}}
        <div class="auth-footer" style="margin-top: 32px; border-bottom: none;">
            <p>¿Necesitas ayuda?</p>
            <a href="{{ route('ayuda') }}">Centro de ayuda</a>
        </div>

        <div class="auth-terms">
            <p>Este sitio está protegido por reCAPTCHA y se aplican la <a href="#">Política de Privacidad</a> y
                los <a href="#">Términos de Servicio</a> de Google.</p>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // =============================================
            // 1. FUNCIONALIDAD PARA MOSTRAR/OCULTAR CONTRASEÑA
            // =============================================
            const togglePassword = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');

            if (togglePassword && passwordInput) {
                togglePassword.addEventListener('click', function() {
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);

                    const icon = this.querySelector('i');
                    if (type === 'password') {
                        icon.className = 'fas fa-eye';
                    } else {
                        icon.className = 'fas fa-eye-slash';
                    }
                });
            }

            // =============================================
            // 2. MANEJO DEL ENVÍO DEL FORMULARIO
            // =============================================
            const confirmForm = document.getElementById('confirmForm');
            const submitButton = document.getElementById('submitButton');
            const submitText = document.getElementById('submitText');

            if (confirmForm) {
                confirmForm.addEventListener('submit', function(e) {
                    // --- Validación básica antes de enviar ---
                    const password = passwordInput.value.trim();

                    // Remover errores de cliente anteriores
                    const oldClientError = passwordInput.closest('.input-group').querySelector('.client-error');
                    if (oldClientError) oldClientError.remove();

                    if (!password) {
                        e.preventDefault();
                        const errorDiv = document.createElement('div');
                        errorDiv.className = 'error-message client-error';
                        errorDiv.innerHTML =
                            '<i class="fas fa-exclamation-circle"></i> La contraseña es obligatoria';
                        passwordInput.closest('.input-group').appendChild(errorDiv);
                        passwordInput.focus();
                        return;
                    }

                    // --- Si todo está bien, mostrar estado de carga ---
                    submitButton.classList.add('loading');
                    submitText.textContent = 'CONFIRMANDO...';
                });
            }

            // Si hay errores del servidor, restaurar el botón
            @if ($errors->any())
                submitButton.classList.remove('loading');
                submitText.textContent = 'CONFIRMAR';
            @endif

            // =============================================
            // 3. ENFOCAR EL CAMPO DE CONTRASEÑA
            // =============================================
            if (passwordInput) {
                passwordInput.focus();
            }

            // =============================================
            // 4. CERRAR ALERTAS AUTOMÁTICAMENTE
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

    <style>
        /* ============================================
           ESTILOS ADICIONALES PARA CONFIRMAR CONTRASEÑA
           ============================================ */
        
        /* El input no debe tener restricción de espacios aquí
           porque es la contraseña actual del usuario */
        .auth-container .input-group input {
            background-color: var(--bg-card);
            border: 1px solid var(--border-color);
            color: var(--text-main);
            border-radius: 4px;
            padding: 14px;
            font-size: 16px;
            transition: all 0.2s ease;
            width: 100%;
        }

        .auth-container .input-group input:hover {
            border-color: var(--text-main);
        }

        .auth-container .input-group input:focus {
            outline: none;
            border-color: var(--text-main);
            background-color: var(--bg-base);
            border-width: 2px;
            padding: 13px;
        }

        .auth-container .input-group input.is-invalid {
            border-color: #f87171;
        }

        .auth-container .input-group input.is-invalid:focus {
            box-shadow: 0 0 0 3px rgba(248, 113, 113, 0.15);
        }

        /* Ajuste para el footer */
        .auth-footer {
            margin-top: 40px;
            text-align: center;
            width: 100%;
            padding-bottom: 0;
            border-bottom: none;
        }

        .auth-footer p {
            color: var(--text-muted);
            font-weight: bold;
            font-size: 15px;
            margin-bottom: 8px;
        }

        .auth-footer a {
            color: var(--text-main);
            font-weight: bold;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .auth-footer a:hover {
            text-decoration: underline;
            color: var(--primary);
        }

        /* Ajustes responsivos */
        @media (max-width: 768px) {
            .auth-container {
                max-width: 350px;
                padding: 0 16px;
            }

            .auth-title {
                font-size: 28px;
                margin-bottom: 24px;
            }

            .auth-container .input-group input {
                padding: 12px;
                font-size: 15px;
            }

            .auth-container .input-group input:focus {
                padding: 11px;
            }
        }

        @media (max-width: 480px) {
            .auth-title {
                font-size: 24px;
            }

            .auth-container .input-group label {
                font-size: 13px;
            }

            .auth-container .input-group input {
                padding: 10px;
                font-size: 14px;
            }

            .auth-container .input-group input:focus {
                padding: 9px;
            }

            .btn-auth-primary {
                font-size: 14px;
                padding: 12px;
            }
        }
    </style>
</body>
</html>