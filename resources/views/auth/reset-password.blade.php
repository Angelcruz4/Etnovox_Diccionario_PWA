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

        <h1 class="auth-title">Restablecer contraseña</h1>

        <p style="color: var(--text-muted); text-align: center; margin-bottom: 32px; font-size: 14px; line-height: 1.6;">
            Ingresa tu nueva contraseña para restablecer el acceso a tu cuenta.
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

        {{-- FORMULARIO --}}
        <form method="POST" action="{{ route('password.store') }}" class="auth-form" id="resetForm">
            @csrf

            {{-- TOKEN (oculto) --}}
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            {{-- CAMPO: EMAIL (solo lectura) --}}
            <div class="input-group">
                <label for="email">Correo electrónico</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email', $request->email) }}"
                    required
                    autofocus
                    autocomplete="username"
                    readonly
                    style="background-color: var(--bg-base); opacity: 0.7; cursor: not-allowed;"
                >
                @error('email')
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- CAMPO: NUEVA CONTRASEÑA --}}
            <div class="input-group">
                <label for="password">Nueva contraseña</label>
                <div class="password-input-wrapper">
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="new-password"
                        placeholder="Crea una contraseña segura"
                        maxlength="30"
                        onkeydown="if(event.key === ' ') event.preventDefault();"
                        onpaste="event.preventDefault();"
                        ondrop="event.preventDefault();"
                        class="@error('password') is-invalid @enderror"
                    >
                    <button type="button" class="toggle-password" id="togglePassword" aria-label="Mostrar contraseña">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>

                {{-- REQUISITOS DE CONTRASEÑA (Validación en tiempo real) --}}
                <div class="password-requirements">
                    <small>La contraseña debe contener:</small>
                    <ul>
                        <li id="req-length"><i class="fas fa-times-circle"></i> Mínimo 8 caracteres</li>
                        <li id="req-uppercase"><i class="fas fa-times-circle"></i> 1 letra mayúscula</li>
                        <li id="req-lowercase"><i class="fas fa-times-circle"></i> 1 letra minúscula</li>
                        <li id="req-number"><i class="fas fa-times-circle"></i> 1 número</li>
                        <li id="req-special"><i class="fas fa-times-circle"></i> 1 carácter especial (@$!%*?&)</li>
                        <li id="req-no-spaces"><i class="fas fa-times-circle"></i> Sin espacios</li>
                    </ul>
                </div>

                @error('password')
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- CAMPO: CONFIRMAR CONTRASEÑA --}}
            <div class="input-group">
                <label for="password_confirmation">Confirmar contraseña</label>
                <div class="password-input-wrapper">
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                        placeholder="Repite tu contraseña"
                        maxlength="30"
                        onkeydown="if(event.key === ' ') event.preventDefault();"
                        onpaste="event.preventDefault();"
                        ondrop="event.preventDefault();"
                        class="@error('password_confirmation') is-invalid @enderror"
                    >
                    <button type="button" class="toggle-password" id="toggleConfirmPassword" aria-label="Mostrar contraseña">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <div class="error-message" id="passwordMatchError"></div>
                @error('password_confirmation')
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- BOTÓN RESTABLECER --}}
            <button type="submit" class="btn btn-auth-primary" id="submitButton">
                <span id="submitText">RESTABLECER CONTRASEÑA</span>
            </button>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // =============================================
            // 1. FUNCIONALIDAD PARA MOSTRAR/OCULTAR CONTRASEÑA
            // =============================================
            function setupPasswordToggle(passwordInputId, toggleButtonId) {
                const toggleButton = document.getElementById(toggleButtonId);
                const passwordInput = document.getElementById(passwordInputId);

                if (toggleButton && passwordInput) {
                    toggleButton.addEventListener('click', function() {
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
            }

            setupPasswordToggle('password', 'togglePassword');
            setupPasswordToggle('password_confirmation', 'toggleConfirmPassword');

            // =============================================
            // 2. VALIDACIÓN DE CONTRASEÑA EN TIEMPO REAL
            // =============================================
            const passwordInput = document.getElementById('password');
            const confirmPasswordInput = document.getElementById('password_confirmation');
            const passwordMatchError = document.getElementById('passwordMatchError');

            if (passwordInput) {
                passwordInput.addEventListener('input', validatePasswordRequirements);
            }

            if (confirmPasswordInput) {
                confirmPasswordInput.addEventListener('input', validatePasswordMatch);
            }

            /**
             * Valida los requisitos de la contraseña y actualiza la UI.
             */
            function validatePasswordRequirements() {
                const password = passwordInput.value;

                // Longitud (>= 8)
                const lengthValid = password.length >= 8;
                updateRequirement('req-length', lengthValid);

                // Mayúscula
                const uppercaseValid = /[A-Z]/.test(password);
                updateRequirement('req-uppercase', uppercaseValid);

                // Minúscula
                const lowercaseValid = /[a-z]/.test(password);
                updateRequirement('req-lowercase', lowercaseValid);

                // Número
                const numberValid = /[0-9]/.test(password);
                updateRequirement('req-number', numberValid);

                // Carácter especial
                const specialValid = /[@$!%*?&]/.test(password);
                updateRequirement('req-special', specialValid);

                // ✅ Sin espacios
                const noSpacesValid = !/\s/.test(password);
                updateRequirement('req-no-spaces', noSpacesValid);
            }

            /**
             * Actualiza el estilo de un requisito de contraseña.
             */
            function updateRequirement(elementId, isValid) {
                const element = document.getElementById(elementId);
                if (element) {
                    const icon = element.querySelector('i');
                    if (isValid) {
                        element.classList.add('valid');
                        icon.className = 'fas fa-check-circle';
                    } else {
                        element.classList.remove('valid');
                        icon.className = 'fas fa-times-circle';
                    }
                }
            }

            /**
             * Valida que las contraseñas coincidan.
             */
            function validatePasswordMatch() {
                const password = passwordInput.value;
                const confirmPassword = confirmPasswordInput.value;

                if (confirmPassword.length > 0 && password !== confirmPassword) {
                    passwordMatchError.innerHTML = '<i class="fas fa-exclamation-circle"></i> Las contraseñas no coinciden';
                } else {
                    passwordMatchError.innerHTML = '';
                }
            }

            // =============================================
            // 3. MANEJO DEL ENVÍO DEL FORMULARIO
            // =============================================
            const resetForm = document.getElementById('resetForm');
            const submitButton = document.getElementById('submitButton');
            const submitText = document.getElementById('submitText');

            if (resetForm) {
                resetForm.addEventListener('submit', function(e) {
                    // --- Validación final antes de enviar ---
                    const password = passwordInput.value;
                    const confirmPassword = confirmPasswordInput.value;

                    // Verificar todos los requisitos
                    const lengthValid = password.length >= 8;
                    const uppercaseValid = /[A-Z]/.test(password);
                    const lowercaseValid = /[a-z]/.test(password);
                    const numberValid = /[0-9]/.test(password);
                    const specialValid = /[@$!%*?&]/.test(password);
                    const noSpacesValid = !/\s/.test(password);
                    const passwordsMatch = password === confirmPassword;

                    // Si no se cumplen, evitar el envío y mostrar alerta
                    if (!(lengthValid && uppercaseValid && lowercaseValid && numberValid && specialValid &&
                            noSpacesValid && passwordsMatch)) {
                        e.preventDefault();
                        alert(
                            'Por favor, completa todos los requisitos de la contraseña y asegúrate de que coincidan.');
                        return;
                    }

                    // --- Si todo está bien, mostrar estado de carga ---
                    submitButton.classList.add('loading');
                    submitText.textContent = 'RESTABLECIENDO...';
                });
            }

            // Si hay errores del servidor, restaurar el botón
            @if ($errors->any())
                submitButton.classList.remove('loading');
                submitText.textContent = 'RESTABLECER CONTRASEÑA';
            @endif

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
</body>
</html>