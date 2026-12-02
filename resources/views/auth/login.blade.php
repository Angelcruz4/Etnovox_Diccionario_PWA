<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">
    <title>Iniciar sesión | EtnoVox</title>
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
        <!-- Logotipo en imagen -->
        <img src="{{ asset('img/Icono_Aplicacion.png') }}" alt="Logotipo EtnoVox" class="auth-logo-img">

        <h1 class="auth-title">¡Hola de nuevo!</h1>

        {{-- FORMULARIO DE LOGIN CON CSRF Y RUTA LARAVEL --}}
        <form method="POST" action="{{ route('login') }}" class="auth-form" id="loginForm">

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
            @csrf

            {{-- ✅ Campos ocultos para redirigir al checkout --}}
            @if (request()->has('redirect_to') && request()->has('plan_id'))
                <input type="hidden" name="redirect_to" value="{{ request('redirect_to') }}">
                <input type="hidden" name="plan_id" value="{{ request('plan_id') }}">
            @endif

            @if (session('info'))
                <div class="auth-toast-error"
                    style="background: #1e3a5f; border-color: #3b82f6; color: #93c5fd; margin-bottom: 24px;">
                    <i class="fas fa-info-circle"></i>
                    <span>{{ session('info') }}</span>
                    <button class="toast-close" onclick="this.parentElement.remove();">&times;</button>
                </div>
            @endif

            {{-- CAMPO: EMAIL --}}
            <div class="input-group">
                <label for="email">Correo electrónico</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                    autocomplete="email" placeholder="nombre@dominio.com">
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
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                        placeholder="Ingresa tu contraseña" maxlength="30"
                        onkeydown="if(event.key === ' ') event.preventDefault();" onpaste="event.preventDefault();"
                        ondrop="event.preventDefault();">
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

            {{-- RECORDAR SESIÓN Y BOTÓN --}}
            <div class="login-actions">
                <div class="remember-me">
                    <input id="remember_me" type="checkbox" name="remember">
                    <label for="remember_me">Recordar sesión</label>
                </div>

                <a href="{{ route('password.request') }}" class="forgot-password">¿Olvidaste tu contraseña?</a>
            </div>

            <button type="submit" class="btn btn-auth-primary" id="loginSubmitButton">
                <span id="loginSubmitText">INICIAR SESIÓN</span>
            </button>
        </form>

        {{-- DIVISOR --}}
        <div class="auth-divider">
            <span>o</span>
        </div>

        {{-- BOTÓN SOCIAL DE GOOGLE --}}
        <div class="social-buttons">
            <button class="btn-social google" id="googleLoginBtn">
                <img src="{{ asset('img/logo_google.webp') }}" alt="Google" class="social-icon-img">
                <span>Continuar con Google</span>
            </button>
        </div>

        {{-- PIE DE PÁGINA --}}
        <div class="auth-footer">
            <p>¿No tienes cuenta?</p>
            <a href="{{ route('register') }}">Regístrate</a>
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
            // 2. VALIDACIÓN EN TIEMPO REAL PARA EL CAMPO EMAIL
            // =============================================
            const emailInput = document.getElementById('email');
            const emailError = document.querySelector('.input-group .error-message');

            if (emailInput) {
                emailInput.addEventListener('blur', function() {
                    const email = this.value.trim();
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                    if (email && !emailRegex.test(email)) {
                        // Si hay un mensaje de error de Laravel, no lo sobrescribimos
                        if (!this.closest('.input-group').querySelector(
                                '.error-message:not(.server-error)')) {
                            const errorDiv = document.createElement('div');
                            errorDiv.className = 'error-message client-error';
                            errorDiv.innerHTML =
                                '<i class="fas fa-exclamation-circle"></i> Por favor, ingresa un correo electrónico válido';

                            // Remover errores del cliente anteriores
                            const oldClientError = this.closest('.input-group').querySelector(
                                '.client-error');
                            if (oldClientError) oldClientError.remove();

                            this.closest('.input-group').appendChild(errorDiv);
                        }
                    } else {
                        const clientError = this.closest('.input-group').querySelector('.client-error');
                        if (clientError) clientError.remove();
                    }
                });
            }

            // =============================================
            // 3. MANEJO DEL ENVÍO DEL FORMULARIO
            // =============================================
            const loginForm = document.getElementById('loginForm');
            const loginButton = document.getElementById('loginSubmitButton');
            const loginButtonText = document.getElementById('loginSubmitText');

            if (loginForm) {
                loginForm.addEventListener('submit', function(e) {
                    // --- Validación básica antes de enviar ---
                    const email = emailInput.value.trim();
                    const password = passwordInput.value.trim();

                    let hasError = false;

                    // Validar email
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!email) {
                        e.preventDefault();
                        showFieldError(emailInput, 'El correo electrónico es obligatorio');
                        hasError = true;
                    } else if (!emailRegex.test(email)) {
                        e.preventDefault();
                        showFieldError(emailInput, 'Por favor, ingresa un correo electrónico válido');
                        hasError = true;
                    }

                    // Validar contraseña
                    if (!password) {
                        e.preventDefault();
                        showFieldError(passwordInput, 'La contraseña es obligatoria');
                        hasError = true;
                    }

                    if (hasError) {
                        return;
                    }

                    // --- Si todo está bien, mostrar estado de carga ---
                    loginButton.classList.add('loading');
                    loginButtonText.textContent = 'INICIANDO SESIÓN...';
                });
            }

            /**
             * Función para mostrar errores de validación en tiempo real
             */
            function showFieldError(input, message) {
                const group = input.closest('.input-group');

                // Remover errores de cliente anteriores
                const oldClientError = group.querySelector('.client-error');
                if (oldClientError) oldClientError.remove();

                const errorDiv = document.createElement('div');
                errorDiv.className = 'error-message client-error';
                errorDiv.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${message}`;
                group.appendChild(errorDiv);

                input.focus();

                // Limpiar el error cuando el usuario empiece a escribir
                input.addEventListener('input', function() {
                    const clientError = this.closest('.input-group').querySelector('.client-error');
                    if (clientError) clientError.remove();
                }, {
                    once: true
                });
            }

            // =============================================
            // 4. MANEJO DE ERRORES DE SESIÓN (LARAVEL)
            // =============================================
            // Si hay errores de autenticación, mostrarlos de forma amigable
            // @if (session('error'))
            //     const errorMessage = "{{ session('error') }}";
            //     if (errorMessage) {
            //         // Crear un toast o notificación
            //         const toast = document.createElement('div');
            //         toast.className = 'auth-toast-error';
            //         toast.innerHTML = `
        //             <i class="fas fa-exclamation-circle"></i>
        //             <span>${errorMessage}</span>
        //             <button class="toast-close">&times;</button>
        //         `;
            //         document.querySelector('.auth-container').prepend(toast);

            //         // Cerrar toast
            //         toast.querySelector('.toast-close').addEventListener('click', function() {
            //             toast.remove();
            //         });

            //         // Auto-cerrar después de 5 segundos
            //         setTimeout(() => {
            //             if (toast.parentNode) toast.remove();
            //         }, 5000);
            //     }
            // @enderror

            // Si hay errores de validación del servidor, restaurar el botón
            @if ($errors->any())
                loginButton.classList.remove('loading');
                loginButtonText.textContent = 'INICIAR SESIÓN';
            @endif

            // =============================================
            // 5. FUNCIONALIDAD PARA EL BOTÓN DE GOOGLE
            // =============================================
            const googleBtn = document.getElementById('googleLoginBtn');
            if (googleBtn) {
                googleBtn.addEventListener('click', function() {
                    // Redirigir a la ruta de login con Google
                    window.location.href = "{{ route('login.google') }}";
                });
            }

            // =============================================
            // 6. ENFOCAR EL CAMPO DE EMAIL SI ESTÁ VACÍO
            // =============================================
            if (emailInput && !emailInput.value) {
                emailInput.focus();
            }
        });
    </script>
</body>

</html>
