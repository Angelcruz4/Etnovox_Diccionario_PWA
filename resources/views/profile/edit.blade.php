@php
    $layout = Auth::user()->role->slug === 'user' ? 'layouts.base' : 'layouts.admin';
@endphp

@extends($layout)

@section('title', 'Editar Perfil | EtnoVox')

{{-- Para el layout base (usuarios) --}}
@section('contenido')
    <div class="settings-wrapper">
        <a href="{{ route('admin_cuenta') }}" class="btn-circle-back" aria-label="Volver a cuenta">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
        </a>
        <h1 class="settings-title">Editar perfil</h1>

        {{-- ============================================
        NOTIFICACIONES DE ÉXITO
        ============================================ --}}
        @if (session('status') === 'profile-updated')
            <div class="alert alert-success alert-dismissible" role="alert">
                <div class="alert-content">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>¡Perfil actualizado exitosamente!</span>
                </div>
                <button type="button" class="alert-close" onclick="this.parentElement.remove()">
                    <i class="bi bi-x"></i>
                </button>
            </div>
        @endif

        @if (session('status') === 'password-updated')
            <div class="alert alert-success alert-dismissible" role="alert">
                <div class="alert-content">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>¡Contraseña actualizada exitosamente!</span>
                </div>
                <button type="button" class="alert-close" onclick="this.parentElement.remove()">
                    <i class="bi bi-x"></i>
                </button>
            </div>
        @endif

        {{-- ============================================
        ✅ MOSTRAR TODOS LOS ERRORES (PRINCIPAL + updatePassword + userDeletion)
        ============================================ --}}
        @php
            $hasErrors =
                $errors->any() ||
                (method_exists($errors, 'getBag') && $errors->getBag('updatePassword')->any()) ||
                (method_exists($errors, 'getBag') && $errors->getBag('userDeletion')->any());
        @endphp

        @if ($hasErrors)
            <div class="alert alert-error alert-dismissible" role="alert">
                <div class="alert-content">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <span>
                        {{-- Errores del bag principal --}}
                        @if ($errors->any())
                            @foreach ($errors->all() as $error)
                                {{ $error }}
                            @endforeach
                        @endif

                        {{-- Errores del bag updatePassword --}}
                        @if (method_exists($errors, 'getBag') && $errors->getBag('updatePassword')->any())
                            @foreach ($errors->getBag('updatePassword')->all() as $error)
                                {{ $error }}
                            @endforeach
                        @endif

                        {{-- ✅ Errores del bag userDeletion --}}
                        @if (method_exists($errors, 'getBag') && $errors->getBag('userDeletion')->any())
                            @foreach ($errors->getBag('userDeletion')->all() as $error)
                                {{ $error }}
                            @endforeach
                        @endif
                    </span>
                </div>
                <button type="button" class="alert-close" onclick="this.parentElement.remove()">
                    <i class="bi bi-x"></i>
                </button>
            </div>
        @endif

        {{-- ============================================
        FORMULARIO DE INFORMACIÓN PERSONAL
        ============================================ --}}
        <div class="profile-card">
            <h2 class="profile-card-title">
                <i class="bi bi-person-circle"></i> Información personal
            </h2>

            <form method="POST" action="{{ route('profile.update') }}" class="auth-form" id="profileForm">
                @csrf
                @method('PATCH')

                <div class="input-group">
                    <label for="name">Nombre completo</label>
                    <input type="text" id="name" name="name" value="{{ old('name', Auth::user()->name) }}"
                        required autofocus placeholder="Ej. Pedro Santiago Domínguez"
                        class="@error('name') is-invalid @enderror">
                    @error('name')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="input-group">
                    <label for="email">Correo electrónico</label>
                    <input type="email" id="email" name="email" value="{{ old('email', Auth::user()->email) }}"
                        required placeholder="nombre@dominio.com" class="@error('email') is-invalid @enderror">
                    @error('email')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                    {{-- <small style="color: var(--text-muted); font-size: 12px; margin-top: 4px;">
                        Si cambias tu email, deberás verificarlo nuevamente.
                    </small> --}}
                </div>

                <div class="settings-actions">
                    <a href="{{ route('admin_cuenta') }}" class="btn-text">Cancelar</a>
                    <button type="submit" class="btn btn-auth-primary" id="btnSaveProfile">
                        <span id="btnSaveText">Guardar perfil</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- ============================================
        FORMULARIO DE CAMBIAR CONTRASEÑA
        ============================================ --}}
        <div class="profile-card" style="margin-top: 32px;">
            <h2 class="profile-card-title">
                <i class="bi bi-shield-lock"></i> Cambiar contraseña
            </h2>

            <form method="POST" action="{{ route('password.update') }}" class="auth-form" id="passwordForm">
                @csrf
                @method('PUT')

                {{-- CONTRASEÑA ACTUAL --}}
                <div class="input-group">
                    <label for="current_password">Contraseña actual</label>
                    <div class="password-input-wrapper">
                        <input id="current_password" type="password" name="current_password" required
                            placeholder="Ingresa tu contraseña actual" autocomplete="current-password"
                            class="@error('current_password', 'updatePassword') is-invalid @enderror">
                        <button type="button" class="toggle-password" data-target="current_password"
                            aria-label="Mostrar contraseña">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    {{-- ✅ ERROR DEL BAG updatePassword --}}
                    @error('current_password', 'updatePassword')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- NUEVA CONTRASEÑA --}}
                <div class="input-group">
                    <label for="password">Nueva contraseña</label>
                    <div class="password-input-wrapper">
                        <input id="password" type="password" name="password" required
                            placeholder="Crea una contraseña segura" maxlength="30"
                            onkeydown="if(event.key === ' ') event.preventDefault();" onpaste="event.preventDefault();"
                            ondrop="event.preventDefault();"
                            class="@error('password', 'updatePassword') is-invalid @enderror">
                        <button type="button" class="toggle-password" data-target="password"
                            aria-label="Mostrar contraseña">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>

                    {{-- REQUISITOS DE CONTRASEÑA --}}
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

                    {{-- ✅ ERROR DEL BAG updatePassword --}}
                    @error('password', 'updatePassword')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- CONFIRMAR CONTRASEÑA --}}
                <div class="input-group">
                    <label for="password_confirmation">Confirmar nueva contraseña</label>
                    <div class="password-input-wrapper">
                        <input id="password_confirmation" type="password" name="password_confirmation" required
                            placeholder="Repite tu nueva contraseña" maxlength="30"
                            onkeydown="if(event.key === ' ') event.preventDefault();" onpaste="event.preventDefault();"
                            ondrop="event.preventDefault();"
                            class="@error('password_confirmation', 'updatePassword') is-invalid @enderror">
                        <button type="button" class="toggle-password" data-target="password_confirmation"
                            aria-label="Mostrar contraseña">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div class="error-message" id="passwordMatchError"></div>
                    {{-- ✅ ERROR DEL BAG updatePassword --}}
                    @error('password_confirmation', 'updatePassword')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="settings-actions">
                    <a href="{{ route('admin_cuenta') }}" class="btn-text">Cancelar</a>
                    <button type="submit" class="btn btn-auth-primary" id="btnSavePassword">
                        <span id="btnSavePasswordText">Actualizar contraseña</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- ============================================
        ELIMINAR CUENTA
        ============================================ --}}
        {{-- <div class="profile-card" style="margin-top: 32px; border-color: rgba(248, 113, 113, 0.3);">
            <h2 class="profile-card-title" style="color: #f87171;">
                <i class="bi bi-exclamation-triangle-fill"></i> Eliminar cuenta
            </h2>
            <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 16px;">
                Una vez que elimines tu cuenta, no podrás recuperarla. Todos tus datos serán eliminados permanentemente.
            </p>

            <form method="POST" action="{{ route('profile.destroy') }}" id="deleteAccountForm"
                onsubmit="return confirm('¿Estás seguro de eliminar tu cuenta? Esta acción no se puede deshacer.');">
                @csrf
                @method('DELETE')

                <div class="input-group">
                    <label for="delete_password">Confirma tu contraseña para eliminar la cuenta</label>
                    <div class="password-input-wrapper">
                        <input id="delete_password" type="password" name="password" required
                            placeholder="Ingresa tu contraseña actual" class="@error('password') is-invalid @enderror">
                        <button type="button" class="toggle-password" data-target="delete_password"
                            aria-label="Mostrar contraseña">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    
                    @error('password', 'userDeletion')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-delete-account">
                    <i class="bi bi-trash3"></i> Eliminar cuenta permanentemente
                </button>
            </form>
        </div> --}}
    </div>

    {{-- ============================================
    SCRIPTS
    ============================================ --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // =============================================
            // 1. TOGGLE PARA MOSTRAR/OCULTAR CONTRASEÑA
            // =============================================
            document.querySelectorAll('.toggle-password').forEach(function(button) {
                button.addEventListener('click', function() {
                    const targetId = this.dataset.target;
                    const input = document.getElementById(targetId);
                    const icon = this.querySelector('i');

                    if (input) {
                        const type = input.getAttribute('type') === 'password' ? 'text' :
                            'password';
                        input.setAttribute('type', type);

                        if (type === 'password') {
                            icon.className = 'fas fa-eye';
                        } else {
                            icon.className = 'fas fa-eye-slash';
                        }
                    }
                });
            });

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

            function validatePasswordRequirements() {
                const password = passwordInput.value;

                updateRequirement('req-length', password.length >= 8);
                updateRequirement('req-uppercase', /[A-Z]/.test(password));
                updateRequirement('req-lowercase', /[a-z]/.test(password));
                updateRequirement('req-number', /[0-9]/.test(password));
                updateRequirement('req-special', /[@$!%*?&]/.test(password));
                updateRequirement('req-no-spaces', !/\s/.test(password));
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
                    passwordMatchError.innerHTML =
                        '<i class="fas fa-exclamation-circle"></i> Las contraseñas no coinciden';
                } else {
                    passwordMatchError.innerHTML = '';
                }
            }

            // =============================================
            // 3. MANEJO DEL ENVÍO DEL FORMULARIO DE PERFIL
            // =============================================
            const profileForm = document.getElementById('profileForm');
            const btnSaveProfile = document.getElementById('btnSaveProfile');
            const btnSaveText = document.getElementById('btnSaveText');

            if (profileForm) {
                profileForm.addEventListener('submit', function() {
                    btnSaveProfile.classList.add('loading');
                    btnSaveText.textContent = 'GUARDANDO...';
                });
            }

            // =============================================
            // 4. MANEJO DEL ENVÍO DEL FORMULARIO DE CONTRASEÑA
            // =============================================
            const passwordForm = document.getElementById('passwordForm');
            const btnSavePassword = document.getElementById('btnSavePassword');
            const btnSavePasswordText = document.getElementById('btnSavePasswordText');

            if (passwordForm) {
                passwordForm.addEventListener('submit', function(e) {
                    const password = passwordInput.value;
                    const confirmPassword = confirmPasswordInput.value;

                    const lengthValid = password.length >= 8;
                    const uppercaseValid = /[A-Z]/.test(password);
                    const lowercaseValid = /[a-z]/.test(password);
                    const numberValid = /[0-9]/.test(password);
                    const specialValid = /[@$!%*?&]/.test(password);
                    const noSpacesValid = !/\s/.test(password);
                    const passwordsMatch = password === confirmPassword;

                    if (!(lengthValid && uppercaseValid && lowercaseValid && numberValid && specialValid &&
                            noSpacesValid && passwordsMatch)) {
                        e.preventDefault();
                        alert(
                            'Por favor, completa todos los requisitos de la contraseña y asegúrate de que coincidan.'
                        );
                        return;
                    }

                    btnSavePassword.classList.add('loading');
                    btnSavePasswordText.textContent = 'ACTUALIZANDO...';
                });
            }

            // =============================================
            // 5. RESTAURAR BOTONES SI HAY ERRORES
            // =============================================
            @php
                $hasAnyError = $errors->any() || (method_exists($errors, 'getBag') && $errors->getBag('updatePassword')->any()) || (method_exists($errors, 'getBag') && $errors->getBag('userDeletion')->any());
            @endphp

            @if ($hasAnyError)
                const btnSaveProfile = document.getElementById('btnSaveProfile');
                const btnSaveText = document.getElementById('btnSaveText');
                const btnSavePassword = document.getElementById('btnSavePassword');
                const btnSavePasswordText = document.getElementById('btnSavePasswordText');

                if (btnSaveProfile) {
                    btnSaveProfile.classList.remove('loading');
                    btnSaveText.textContent = 'Guardar perfil';
                }
                if (btnSavePassword) {
                    btnSavePassword.classList.remove('loading');
                    btnSavePasswordText.textContent = 'Actualizar contraseña';
                }
            @endif

            // =============================================
            // 6. ENFOCAR EL PRIMER CAMPO CON ERROR
            // =============================================
            @if ($errors->has('name'))
                document.getElementById('name').focus();
            @elseif ($errors->has('email'))
                document.getElementById('email').focus();
            @elseif ($errors->updatePassword->has('current_password'))
                document.getElementById('current_password').focus();
            @elseif ($errors->updatePassword->has('password'))
                document.getElementById('password').focus();
            @endif
        });
    </script>

    {{-- ============================================
    ESTILOS ADICIONALES
    ============================================ --}}
    <style>
        /* ============================================
                    PROFILE CARD
                    ============================================ */
        .profile-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 28px 32px;
            margin-bottom: 24px;
        }

        .profile-card:last-child {
            margin-bottom: 0;
        }

        .profile-card-title {
            font-family: 'Montserrat', sans-serif;
            font-size: 20px;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile-card-title i {
            color: var(--primary);
            font-size: 22px;
        }

        /* ============================================
                    BOTÓN ELIMINAR CUENTA
                    ============================================ */
        .btn-delete-account {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: #dc2626;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            padding: 14px 24px;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.2s ease;
            width: 100%;
            font-family: 'Inter', sans-serif;
        }

        .btn-delete-account:hover {
            background: #b91c1c;
            transform: scale(1.02);
        }

        .btn-delete-account i {
            font-size: 18px;
        }

        /* ============================================
                    ALERTA DE ERROR (para que se vea bien con los estilos existentes)
                    ============================================ */
        .alert-error {
            background: rgba(248, 113, 113, 0.12);
            color: #f87171;
            border-color: rgba(248, 113, 113, 0.25);
        }

        .alert-error i {
            color: #f87171;
        }

        /* ============================================
                    AJUSTES RESPONSIVE
                    ============================================ */
        @media (max-width: 768px) {
            .profile-card {
                padding: 20px 18px;
            }

            .profile-card-title {
                font-size: 18px;
            }

            .settings-actions {
                flex-direction: column-reverse;
                gap: 12px;
            }

            .settings-actions .btn-text {
                width: 100%;
                text-align: center;
                padding: 10px;
            }

            .settings-actions .btn-auth-primary {
                width: 100%;
                margin-top: 0;
            }
        }

        @media (max-width: 480px) {
            .profile-card {
                padding: 16px 14px;
            }

            .profile-card-title {
                font-size: 16px;
            }

            .profile-card-title i {
                font-size: 18px;
            }

            .btn-delete-account {
                font-size: 14px;
                padding: 12px 20px;
            }
        }

        /* Asegurar que los inputs tengan el estilo correcto */
        .settings-wrapper .input-group input {
            background-color: var(--bg-card);
            border: 1px solid var(--border-color);
            color: var(--text-main);
            border-radius: 4px;
            padding: 14px;
            font-size: 16px;
            transition: all 0.2s ease;
            width: 100%;
        }

        .settings-wrapper .input-group input:hover {
            border-color: var(--text-main);
        }

        .settings-wrapper .input-group input:focus {
            outline: none;
            border-color: var(--text-main);
            background-color: var(--bg-base);
            border-width: 2px;
            padding: 13px;
        }

        .settings-wrapper .input-group input.is-invalid {
            border-color: #f87171;
        }

        .settings-wrapper .input-group input.is-invalid:focus {
            box-shadow: 0 0 0 3px rgba(248, 113, 113, 0.15);
        }

        /* Estilo para los mensajes de error debajo de los inputs */
        .settings-wrapper .input-group .error-message {
            color: #f87171;
            font-size: 13px;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 500;
        }

        .settings-wrapper .input-group .error-message i {
            font-size: 14px;
        }

        /* Ajuste para el scroll en la alerta si hay muchos errores */
        .alert-error .alert-content span {
            display: block;
            max-height: 150px;
            overflow-y: auto;
            padding-right: 8px;
        }

        .alert-error .alert-content span::-webkit-scrollbar {
            width: 4px;
        }

        .alert-error .alert-content span::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 4px;
        }

        .alert-error .alert-content span::-webkit-scrollbar-thumb {
            background: #f87171;
            border-radius: 4px;
        }
    </style>
@endsection





{{-- Para el layout admin --}}
@section('content')
    <div class="settings-wrapper">
        <a href="{{ route('inicio') }}" class="btn-circle-back" aria-label="Volver a cuenta">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
        </a>
        <h1 class="settings-title">Editar perfil</h1>

        {{-- ============================================
        NOTIFICACIONES DE ÉXITO
        ============================================ --}}
        @if (session('status') === 'profile-updated')
            <div class="alert alert-success alert-dismissible" role="alert">
                <div class="alert-content">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>¡Perfil actualizado exitosamente!</span>
                </div>
                <button type="button" class="alert-close" onclick="this.parentElement.remove()">
                    <i class="bi bi-x"></i>
                </button>
            </div>
        @endif

        @if (session('status') === 'password-updated')
            <div class="alert alert-success alert-dismissible" role="alert">
                <div class="alert-content">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>¡Contraseña actualizada exitosamente!</span>
                </div>
                <button type="button" class="alert-close" onclick="this.parentElement.remove()">
                    <i class="bi bi-x"></i>
                </button>
            </div>
        @endif

        {{-- ============================================
        ✅ MOSTRAR TODOS LOS ERRORES (PRINCIPAL + updatePassword + userDeletion)
        ============================================ --}}
        @php
            $hasErrors =
                $errors->any() ||
                (method_exists($errors, 'getBag') && $errors->getBag('updatePassword')->any()) ||
                (method_exists($errors, 'getBag') && $errors->getBag('userDeletion')->any());
        @endphp

        @if ($hasErrors)
            <div class="alert alert-error alert-dismissible" role="alert">
                <div class="alert-content">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <span>
                        {{-- Errores del bag principal --}}
                        @if ($errors->any())
                            @foreach ($errors->all() as $error)
                                {{ $error }}
                            @endforeach
                        @endif

                        {{-- Errores del bag updatePassword --}}
                        @if (method_exists($errors, 'getBag') && $errors->getBag('updatePassword')->any())
                            @foreach ($errors->getBag('updatePassword')->all() as $error)
                                {{ $error }}
                            @endforeach
                        @endif

                        {{-- ✅ Errores del bag userDeletion --}}
                        @if (method_exists($errors, 'getBag') && $errors->getBag('userDeletion')->any())
                            @foreach ($errors->getBag('userDeletion')->all() as $error)
                                {{ $error }}
                            @endforeach
                        @endif
                    </span>
                </div>
                <button type="button" class="alert-close" onclick="this.parentElement.remove()">
                    <i class="bi bi-x"></i>
                </button>
            </div>
        @endif

        {{-- ============================================
        FORMULARIO DE INFORMACIÓN PERSONAL
        ============================================ --}}
        <div class="profile-card">
            <h2 class="profile-card-title">
                <i class="bi bi-person-circle"></i> Información personal
            </h2>

            <form method="POST" action="{{ route('profile.update') }}" class="auth-form" id="profileForm">
                @csrf
                @method('PATCH')

                <div class="input-group">
                    <label for="name">Nombre completo</label>
                    <input type="text" id="name" name="name" value="{{ old('name', Auth::user()->name) }}"
                        required autofocus placeholder="Ej. Pedro Santiago Domínguez"
                        class="@error('name') is-invalid @enderror">
                    @error('name')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="input-group">
                    <label for="email">Correo electrónico</label>
                    <input type="email" id="email" name="email" value="{{ old('email', Auth::user()->email) }}"
                        required placeholder="nombre@dominio.com" class="@error('email') is-invalid @enderror">
                    @error('email')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                    {{-- <small style="color: var(--text-muted); font-size: 12px; margin-top: 4px;">
                        Si cambias tu email, deberás verificarlo nuevamente.
                    </small> --}}
                </div>

                <div class="settings-actions">
                    <a href="{{ route('admin_cuenta') }}" class="btn-text">Cancelar</a>
                    <button type="submit" class="btn btn-auth-primary" id="btnSaveProfile">
                        <span id="btnSaveText">Guardar perfil</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- ============================================
        FORMULARIO DE CAMBIAR CONTRASEÑA
        ============================================ --}}
        <div class="profile-card" style="margin-top: 32px;">
            <h2 class="profile-card-title">
                <i class="bi bi-shield-lock"></i> Cambiar contraseña
            </h2>

            <form method="POST" action="{{ route('password.update') }}" class="auth-form" id="passwordForm">
                @csrf
                @method('PUT')

                {{-- CONTRASEÑA ACTUAL --}}
                <div class="input-group">
                    <label for="current_password">Contraseña actual</label>
                    <div class="password-input-wrapper">
                        <input id="current_password" type="password" name="current_password" required
                            placeholder="Ingresa tu contraseña actual" autocomplete="current-password"
                            class="@error('current_password', 'updatePassword') is-invalid @enderror">
                        <button type="button" class="toggle-password" data-target="current_password"
                            aria-label="Mostrar contraseña">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    {{-- ✅ ERROR DEL BAG updatePassword --}}
                    @error('current_password', 'updatePassword')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- NUEVA CONTRASEÑA --}}
                <div class="input-group">
                    <label for="password">Nueva contraseña</label>
                    <div class="password-input-wrapper">
                        <input id="password" type="password" name="password" required
                            placeholder="Crea una contraseña segura" maxlength="30"
                            onkeydown="if(event.key === ' ') event.preventDefault();" onpaste="event.preventDefault();"
                            ondrop="event.preventDefault();"
                            class="@error('password', 'updatePassword') is-invalid @enderror">
                        <button type="button" class="toggle-password" data-target="password"
                            aria-label="Mostrar contraseña">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>

                    {{-- REQUISITOS DE CONTRASEÑA --}}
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

                    {{-- ✅ ERROR DEL BAG updatePassword --}}
                    @error('password', 'updatePassword')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- CONFIRMAR CONTRASEÑA --}}
                <div class="input-group">
                    <label for="password_confirmation">Confirmar nueva contraseña</label>
                    <div class="password-input-wrapper">
                        <input id="password_confirmation" type="password" name="password_confirmation" required
                            placeholder="Repite tu nueva contraseña" maxlength="30"
                            onkeydown="if(event.key === ' ') event.preventDefault();" onpaste="event.preventDefault();"
                            ondrop="event.preventDefault();"
                            class="@error('password_confirmation', 'updatePassword') is-invalid @enderror">
                        <button type="button" class="toggle-password" data-target="password_confirmation"
                            aria-label="Mostrar contraseña">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div class="error-message" id="passwordMatchError"></div>
                    {{-- ✅ ERROR DEL BAG updatePassword --}}
                    @error('password_confirmation', 'updatePassword')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="settings-actions">
                    <a href="{{ route('admin_cuenta') }}" class="btn-text">Cancelar</a>
                    <button type="submit" class="btn btn-auth-primary" id="btnSavePassword">
                        <span id="btnSavePasswordText">Actualizar contraseña</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ============================================
    SCRIPTS
    ============================================ --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // =============================================
            // 1. TOGGLE PARA MOSTRAR/OCULTAR CONTRASEÑA
            // =============================================
            document.querySelectorAll('.toggle-password').forEach(function(button) {
                button.addEventListener('click', function() {
                    const targetId = this.dataset.target;
                    const input = document.getElementById(targetId);
                    const icon = this.querySelector('i');

                    if (input) {
                        const type = input.getAttribute('type') === 'password' ? 'text' :
                            'password';
                        input.setAttribute('type', type);

                        if (type === 'password') {
                            icon.className = 'fas fa-eye';
                        } else {
                            icon.className = 'fas fa-eye-slash';
                        }
                    }
                });
            });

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

            function validatePasswordRequirements() {
                const password = passwordInput.value;

                updateRequirement('req-length', password.length >= 8);
                updateRequirement('req-uppercase', /[A-Z]/.test(password));
                updateRequirement('req-lowercase', /[a-z]/.test(password));
                updateRequirement('req-number', /[0-9]/.test(password));
                updateRequirement('req-special', /[@$!%*?&]/.test(password));
                updateRequirement('req-no-spaces', !/\s/.test(password));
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
                    passwordMatchError.innerHTML =
                        '<i class="fas fa-exclamation-circle"></i> Las contraseñas no coinciden';
                } else {
                    passwordMatchError.innerHTML = '';
                }
            }

            // =============================================
            // 3. MANEJO DEL ENVÍO DEL FORMULARIO DE PERFIL
            // =============================================
            const profileForm = document.getElementById('profileForm');
            const btnSaveProfile = document.getElementById('btnSaveProfile');
            const btnSaveText = document.getElementById('btnSaveText');

            if (profileForm) {
                profileForm.addEventListener('submit', function() {
                    btnSaveProfile.classList.add('loading');
                    btnSaveText.textContent = 'GUARDANDO...';
                });
            }

            // =============================================
            // 4. MANEJO DEL ENVÍO DEL FORMULARIO DE CONTRASEÑA
            // =============================================
            const passwordForm = document.getElementById('passwordForm');
            const btnSavePassword = document.getElementById('btnSavePassword');
            const btnSavePasswordText = document.getElementById('btnSavePasswordText');

            if (passwordForm) {
                passwordForm.addEventListener('submit', function(e) {
                    const password = passwordInput.value;
                    const confirmPassword = confirmPasswordInput.value;

                    const lengthValid = password.length >= 8;
                    const uppercaseValid = /[A-Z]/.test(password);
                    const lowercaseValid = /[a-z]/.test(password);
                    const numberValid = /[0-9]/.test(password);
                    const specialValid = /[@$!%*?&]/.test(password);
                    const noSpacesValid = !/\s/.test(password);
                    const passwordsMatch = password === confirmPassword;

                    if (!(lengthValid && uppercaseValid && lowercaseValid && numberValid && specialValid &&
                            noSpacesValid && passwordsMatch)) {
                        e.preventDefault();
                        alert(
                            'Por favor, completa todos los requisitos de la contraseña y asegúrate de que coincidan.'
                        );
                        return;
                    }

                    btnSavePassword.classList.add('loading');
                    btnSavePasswordText.textContent = 'ACTUALIZANDO...';
                });
            }

            // =============================================
            // 5. RESTAURAR BOTONES SI HAY ERRORES
            // =============================================
            @php
                $hasAnyError = $errors->any() || (method_exists($errors, 'getBag') && $errors->getBag('updatePassword')->any()) || (method_exists($errors, 'getBag') && $errors->getBag('userDeletion')->any());
            @endphp

            @if ($hasAnyError)
                const btnSaveProfile = document.getElementById('btnSaveProfile');
                const btnSaveText = document.getElementById('btnSaveText');
                const btnSavePassword = document.getElementById('btnSavePassword');
                const btnSavePasswordText = document.getElementById('btnSavePasswordText');

                if (btnSaveProfile) {
                    btnSaveProfile.classList.remove('loading');
                    btnSaveText.textContent = 'Guardar perfil';
                }
                if (btnSavePassword) {
                    btnSavePassword.classList.remove('loading');
                    btnSavePasswordText.textContent = 'Actualizar contraseña';
                }
            @endif

            // =============================================
            // 6. ENFOCAR EL PRIMER CAMPO CON ERROR
            // =============================================
            @if ($errors->has('name'))
                document.getElementById('name').focus();
            @elseif ($errors->has('email'))
                document.getElementById('email').focus();
            @elseif ($errors->updatePassword->has('current_password'))
                document.getElementById('current_password').focus();
            @elseif ($errors->updatePassword->has('password'))
                document.getElementById('password').focus();
            @endif
        });
    </script>

    {{-- ============================================
    ESTILOS ADICIONALES
    ============================================ --}}
    <style>
        /* ============================================
                    PROFILE CARD
                    ============================================ */
        .profile-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 28px 32px;
            margin-bottom: 24px;
        }

        .profile-card:last-child {
            margin-bottom: 0;
        }

        .profile-card-title {
            font-family: 'Montserrat', sans-serif;
            font-size: 20px;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile-card-title i {
            color: var(--primary);
            font-size: 22px;
        }

        /* ============================================
                    BOTÓN ELIMINAR CUENTA
                    ============================================ */
        .btn-delete-account {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: #dc2626;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            padding: 14px 24px;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.2s ease;
            width: 100%;
            font-family: 'Inter', sans-serif;
        }

        .btn-delete-account:hover {
            background: #b91c1c;
            transform: scale(1.02);
        }

        .btn-delete-account i {
            font-size: 18px;
        }

        /* ============================================
                    ALERTA DE ERROR (para que se vea bien con los estilos existentes)
                    ============================================ */
        .alert-error {
            background: rgba(248, 113, 113, 0.12);
            color: #f87171;
            border-color: rgba(248, 113, 113, 0.25);
        }

        .alert-error i {
            color: #f87171;
        }

        /* ============================================
                    AJUSTES RESPONSIVE
                    ============================================ */
        @media (max-width: 768px) {
            .profile-card {
                padding: 20px 18px;
            }

            .profile-card-title {
                font-size: 18px;
            }

            .settings-actions {
                flex-direction: column-reverse;
                gap: 12px;
            }

            .settings-actions .btn-text {
                width: 100%;
                text-align: center;
                padding: 10px;
            }

            .settings-actions .btn-auth-primary {
                width: 100%;
                margin-top: 0;
            }
        }

        @media (max-width: 480px) {
            .profile-card {
                padding: 16px 14px;
            }

            .profile-card-title {
                font-size: 16px;
            }

            .profile-card-title i {
                font-size: 18px;
            }

            .btn-delete-account {
                font-size: 14px;
                padding: 12px 20px;
            }
        }

        /* Asegurar que los inputs tengan el estilo correcto */
        .settings-wrapper .input-group input {
            background-color: var(--bg-card);
            border: 1px solid var(--border-color);
            color: var(--text-main);
            border-radius: 4px;
            padding: 14px;
            font-size: 16px;
            transition: all 0.2s ease;
            width: 100%;
        }

        .settings-wrapper .input-group input:hover {
            border-color: var(--text-main);
        }

        .settings-wrapper .input-group input:focus {
            outline: none;
            border-color: var(--text-main);
            background-color: var(--bg-base);
            border-width: 2px;
            padding: 13px;
        }

        .settings-wrapper .input-group input.is-invalid {
            border-color: #f87171;
        }

        .settings-wrapper .input-group input.is-invalid:focus {
            box-shadow: 0 0 0 3px rgba(248, 113, 113, 0.15);
        }

        /* Estilo para los mensajes de error debajo de los inputs */
        .settings-wrapper .input-group .error-message {
            color: #f87171;
            font-size: 13px;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 500;
        }

        .settings-wrapper .input-group .error-message i {
            font-size: 14px;
        }

        /* Ajuste para el scroll en la alerta si hay muchos errores */
        .alert-error .alert-content span {
            display: block;
            max-height: 150px;
            overflow-y: auto;
            padding-right: 8px;
        }

        .alert-error .alert-content span::-webkit-scrollbar {
            width: 4px;
        }

        .alert-error .alert-content span::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 4px;
        }

        .alert-error .alert-content span::-webkit-scrollbar-thumb {
            background: #f87171;
            border-radius: 4px;
        }
    </style>
@endsection
