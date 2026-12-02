<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">
    <title>Registrarse | EtnoVox</title>
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <script src="{{ asset('js/register-sw.js') }}" defer></script>
    <!-- Importación de fuentes -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="auth-body">

    <!-- Flecha para regresar -->
    <a href="{{ route('inicio') }}" class="btn-back">
        <span>&larr;</span> Volver al inicio
    </a>

    <div class="auth-container">
        <!-- Logotipo en imagen -->
        <img src="{{ asset('img/Icono_Aplicacion.png') }}" alt="Logotipo EtnoVox" class="auth-logo-img">

        <h1 class="auth-title">Regístrate para empezar</h1>

        {{-- FORMULARIO DE REGISTRO CON CSRF Y RUTA LARAVEL --}}
        <form method="POST" action="{{ route('register') }}" class="auth-form" id="registerForm">
            @csrf

            {{-- CAMPO: NOMBRE --}}
            <div class="input-group">
                <label for="name">Nombre completo</label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    autofocus
                    autocomplete="name"
                    placeholder="Ej. Pedro Santiago Domínguez"
                >
                @error('name')
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- CAMPO: EMAIL --}}
            <div class="input-group">
                <label for="email">Dirección de email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autocomplete="email"
                    placeholder="nombre@dominio.com"
                >
                @error('email')
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- CAMPO: CONTRASEÑA --}}
            <div class="input-group">
                <label for="password">Contraseña</label>
                <div class="password-input-wrapper">
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="new-password"
                        placeholder="Crea una contraseña segura"
                        maxlength="30"
                        onkeydown="if(event.key === ' ') event.preventDefault();" onpaste="event.preventDefault();"
                        ondrop="event.preventDefault();">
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
                        onkeydown="if(event.key === ' ') event.preventDefault();" onpaste="event.preventDefault();"
                        ondrop="event.preventDefault();">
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

            {{-- ✅ CHECKBOX: TÉRMINOS Y CONDICIONES --}}
            <div class="input-group" style="margin-top: 8px;">
                <div style="display: flex; align-items: flex-start; gap: 12px;">
                    <input
                        type="checkbox"
                        id="terms"
                        name="terms"
                        
                        style="margin-top: 4px; width: 18px; height: 18px; accent-color: var(--primary); cursor: pointer; flex-shrink: 0;"
                    >
                    <label for="terms" style="font-size: 13px; color: var(--text-muted); cursor: pointer; line-height: 1.5; font-weight: 400;">
                        Acepto los
                        <a href="{{ route('terminos') }}" target="_blank" style="color: var(--text-main); font-weight: 600; text-decoration: underline; transition: color 0.2s ease;">
                            Términos de Servicio
                        </a>
                        y el
                        <a href="{{ route('privacidad') }}" target="_blank" style="color: var(--text-main); font-weight: 600; text-decoration: underline; transition: color 0.2s ease;">
                            Aviso de Privacidad
                        </a>
                        de EtnoVox.
                    </label>
                </div>
                <div class="error-message" id="termsError" style="display: none;">
                    <i class="fas fa-exclamation-circle"></i> Debes aceptar los términos para registrarte.
                </div>
                @error('terms')
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                    </div>
                @enderror
            </div>

            <button type="submit" class="btn btn-auth-primary" id="registerSubmitButton">
                <span id="registerSubmitText">REGISTRARME</span>
            </button>
        </form>

        {{-- DIVISOR --}}
        <div class="auth-divider">
            <span>o</span>
        </div>

        {{-- BOTONES SOCIALES --}}
        <div class="social-buttons">
            <button class="btn-social google" id="googleLoginBtn">
                <img src="{{ asset('img/logo_google.webp') }}" alt="Google" class="social-icon-img">
                <span>Registrarme con Google</span>
            </button>
        </div>

        {{-- PIE DE PÁGINA --}}
        <div class="auth-footer">
            <p>¿Ya tienes una cuenta?</p>
            <a href="{{ route('login') }}">Iniciar sesión</a>
        </div>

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

                const lengthValid = password.length >= 8;
                updateRequirement('req-length', lengthValid);

                const uppercaseValid = /[A-Z]/.test(password);
                updateRequirement('req-uppercase', uppercaseValid);

                const lowercaseValid = /[a-z]/.test(password);
                updateRequirement('req-lowercase', lowercaseValid);

                const numberValid = /[0-9]/.test(password);
                updateRequirement('req-number', numberValid);

                const specialValid = /[@$!%*?&]/.test(password);
                updateRequirement('req-special', specialValid);
            }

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
            // 3. ✅ VALIDACIÓN DEL CHECKBOX DE TÉRMINOS
            // =============================================
            const termsCheckbox = document.getElementById('terms');
            const termsError = document.getElementById('termsError');

            if (termsCheckbox) {
                // Ocultar error cuando el usuario marque el checkbox
                termsCheckbox.addEventListener('change', function() {
                    if (this.checked) {
                        termsError.style.display = 'none';
                    }
                });
            }

            // =============================================
            // 4. MANEJO DEL ENVÍO DEL FORMULARIO
            // =============================================
            const registerForm = document.getElementById('registerForm');
            const registerButton = document.getElementById('registerSubmitButton');
            const registerButtonText = document.getElementById('registerSubmitText');

            registerForm.addEventListener('submit', function(e) {
                // --- Validación de contraseña ---
                const password = passwordInput.value;
                const confirmPassword = confirmPasswordInput.value;

                const lengthValid = password.length >= 8;
                const uppercaseValid = /[A-Z]/.test(password);
                const lowercaseValid = /[a-z]/.test(password);
                const numberValid = /[0-9]/.test(password);
                const specialValid = /[@$!%*?&]/.test(password);
                const passwordsMatch = password === confirmPassword;

                if (!(lengthValid && uppercaseValid && lowercaseValid && numberValid && specialValid && passwordsMatch)) {
                    e.preventDefault();
                    alert('Por favor, completa todos los requisitos de la contraseña y asegúrate de que coincidan.');
                    return;
                }

                // --- ✅ VALIDACIÓN DEL CHECKBOX ---
                if (!termsCheckbox.checked) {
                    e.preventDefault();
                    termsError.style.display = 'flex';
                    termsCheckbox.focus();
                    // Scroll suave hacia el checkbox
                    termsCheckbox.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    return;
                }

                // --- Si todo está bien, mostrar estado de carga ---
                registerButton.classList.add('loading');
                registerButtonText.textContent = 'REGISTRANDO...';
            });

            // Si hay errores de validación del servidor, restaurar el botón
            @if($errors->any())
                registerButton.classList.remove('loading');
                registerButtonText.textContent = 'REGISTRARME';
            @endif

            // Enfocar el campo de nombre si está vacío
            const nameInput = document.getElementById('name');
            if (nameInput && !nameInput.value) {
                nameInput.focus();
            }

            // =============================================
            // 5. FUNCIONALIDAD PARA EL BOTÓN DE GOOGLE
            // =============================================
            const googleBtn = document.getElementById('googleLoginBtn');
            if (googleBtn) {
                googleBtn.addEventListener('click', function() {
                    window.location.href = "{{ route('login.google') }}";
                });
            }
        });
    </script>

    {{-- ESTILOS ADICIONALES PARA EL CHECKBOX --}}
    <style>
        /* Estilo para el enlace en el checkbox */
        .auth-container .input-group a {
            transition: color 0.2s ease;
        }

        .auth-container .input-group a:hover {
            color: var(--primary) !important;
        }

        /* Efecto de enfoque para el checkbox */
        .auth-container .input-group input[type="checkbox"]:focus {
            outline: 2px solid var(--primary);
            outline-offset: 2px;
        }

        /* Animación para el error del checkbox */
        #termsError {
            animation: slideDown 0.3s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-5px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

</body>
</html>