{{-- resources/views/admin/usuarios/create.blade.php --}}
@extends('layouts.admin')

@section('title', 'Crear Usuario - EtnoVox Admin')

@section('content')
    <div class="create-user-wrapper">
        {{-- Header con navegación --}}
        <div class="create-user-header">
            <a href="{{ route('admin.usuarios.index') }}" class="btn-back-link">
                <i class="bi bi-arrow-left"></i>
                <span>Volver a usuarios</span>
            </a>
            <h1 class="create-user-title">
                <i class="bi bi-person-plus"></i>
                Crear Nuevo Usuario
            </h1>
            <span class="create-user-hint">Completa los datos para registrar un nuevo usuario en el sistema</span>
        </div>

        {{-- Formulario --}}
        <form method="POST" action="{{ route('admin.usuarios.store') }}" class="create-user-form" id="createUserForm"
            novalidate>
            @csrf

            {{-- Campos del formulario --}}
            <div class="form-card">
                {{-- NOMBRE --}}
                <div class="form-group">
                    <label for="name" class="form-label">
                        <i class="bi bi-person"></i>
                        Nombre completo <span class="text-danger">*</span>
                    </label>
                    <input type="text" id="name" name="name"
                        class="form-input @error('name') is-invalid @enderror" value="{{ old('name') }}" required
                        autofocus placeholder="Ej. Pedro Santiago Domínguez" minlength="2" maxlength="255">
                    <div class="form-error" id="nameError" style="display: none;">
                        <i class="bi bi-exclamation-circle"></i>
                        El nombre debe tener al menos 2 caracteres
                    </div>
                    @error('name')
                        <div class="form-error">
                            <i class="bi bi-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- EMAIL --}}
                <div class="form-group">
                    <label for="email" class="form-label">
                        <i class="bi bi-envelope"></i>
                        Correo electrónico <span class="text-danger">*</span>
                    </label>
                    <input type="email" id="email" name="email"
                        class="form-input @error('email') is-invalid @enderror" value="{{ old('email') }}" required
                        placeholder="nombre@dominio.com">
                    <div class="form-error" id="emailError" style="display: none;">
                        <i class="bi bi-exclamation-circle"></i>
                        Ingresa un correo electrónico válido (ejemplo: usuario@dominio.com)
                    </div>
                    @error('email')
                        <div class="form-error">
                            <i class="bi bi-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- CONTRASEÑA --}}
                <div class="form-group">
                    <label for="password" class="form-label">
                        <i class="bi bi-lock"></i>
                        Contraseña <span class="text-danger">*</span>
                    </label>
                    <div class="password-input-wrapper">
                        <input type="password" id="password" name="password"
                            class="form-input @error('password') is-invalid @enderror" required
                            placeholder="Crea una contraseña segura" maxlength="30"
                            onkeydown="if(event.key === ' ') event.preventDefault();" onpaste="event.preventDefault();"
                            ondrop="event.preventDefault();">
                        <button type="button" class="toggle-password-btn" id="togglePassword"
                            aria-label="Mostrar contraseña">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>

                    {{-- REQUISITOS DE CONTRASEÑA --}}
                    <div class="password-requirements" id="passwordRequirements">
                        <span class="requirements-title">
                            <i class="bi bi-shield-check"></i>
                            La contraseña debe contener:
                        </span>
                        <ul class="requirements-list">
                            <li id="req-length" class="requirement-item">
                                <i class="bi bi-circle"></i>
                                Mínimo 8 caracteres
                            </li>
                            <li id="req-uppercase" class="requirement-item">
                                <i class="bi bi-circle"></i>
                                1 letra mayúscula
                            </li>
                            <li id="req-lowercase" class="requirement-item">
                                <i class="bi bi-circle"></i>
                                1 letra minúscula
                            </li>
                            <li id="req-number" class="requirement-item">
                                <i class="bi bi-circle"></i>
                                1 número
                            </li>
                            <li id="req-special" class="requirement-item">
                                <i class="bi bi-circle"></i>
                                1 carácter especial (@$!%*?&)
                            </li>
                        </ul>
                    </div>

                    @error('password')
                        <div class="form-error">
                            <i class="bi bi-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- CONFIRMAR CONTRASEÑA --}}
                <div class="form-group">
                    <label for="password_confirmation" class="form-label">
                        <i class="bi bi-check-circle"></i>
                        Confirmar contraseña <span class="text-danger">*</span>
                    </label>
                    <div class="password-input-wrapper">
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            class="form-input @error('password_confirmation') is-invalid @enderror" required
                            placeholder="Repite tu contraseña" maxlength="30"
                            onkeydown="if(event.key === ' ') event.preventDefault();" onpaste="event.preventDefault();"
                            ondrop="event.preventDefault();">
                        <button type="button" class="toggle-password-btn" id="toggleConfirmPassword"
                            aria-label="Mostrar contraseña">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <div class="form-error" id="passwordMatchError"></div>
                    @error('password_confirmation')
                        <div class="form-error">
                            <i class="bi bi-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- ROL --}}
                <div class="form-group">
                    <label for="role_id" class="form-label">
                        <i class="bi bi-person-badge"></i>
                        Rol de usuario <span class="text-danger">*</span>
                    </label>
                    <select id="role_id" name="role_id" class="form-select @error('role_id') is-invalid @enderror">
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}" {{-- ✅ Si es un rol "user" y no hay valor antiguo, lo selecciona --}}
                                {{ old('role_id') == $role->id ? 'selected' : ($role->slug === 'user' && !old('role_id') ? 'selected' : '') }}>
                                {{ $role->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('role_id')
                        <div class="form-error">
                            <i class="bi bi-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>

            {{-- Acciones del formulario --}}
            <div class="form-actions">
                <a href="{{ route('admin.usuarios.index') }}" class="btn-cancel">
                    <i class="bi bi-x"></i>
                    Cancelar
                </a>
                <button type="submit" class="btn-submit" id="submitButton">
                    <i class="bi bi-person-plus"></i>
                    <span id="submitText">Crear Usuario</span>
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // =============================================
            // 1. VALIDACIÓN DE NOMBRE EN TIEMPO REAL
            // =============================================
            const nameInput = document.getElementById('name');
            const nameError = document.getElementById('nameError');

            if (nameInput) {
                nameInput.addEventListener('input', function() {
                    const value = this.value.trim();

                    if (value.length > 0 && value.length < 2) {
                        nameError.style.display = 'flex';
                        this.classList.add('is-invalid');
                    } else {
                        nameError.style.display = 'none';
                        this.classList.remove('is-invalid');
                    }
                });

                nameInput.addEventListener('blur', function() {
                    const value = this.value.trim();

                    if (value.length > 0 && value.length < 2) {
                        nameError.style.display = 'flex';
                        this.classList.add('is-invalid');
                    }
                });
            }

            // =============================================
            // 2. VALIDACIÓN DE EMAIL EN TIEMPO REAL
            // =============================================
            const emailInput = document.getElementById('email');
            const emailError = document.getElementById('emailError');

            if (emailInput) {
                const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

                emailInput.addEventListener('input', function() {
                    const value = this.value.trim();

                    if (value.length > 0 && !emailRegex.test(value)) {
                        emailError.style.display = 'flex';
                        this.classList.add('is-invalid');
                    } else {
                        emailError.style.display = 'none';
                        this.classList.remove('is-invalid');
                    }
                });

                emailInput.addEventListener('blur', function() {
                    const value = this.value.trim();

                    if (value.length > 0 && !emailRegex.test(value)) {
                        emailError.style.display = 'flex';
                        this.classList.add('is-invalid');
                    }
                });
            }

            // =============================================
            // 3. MOSTRAR/OCULTAR CONTRASEÑA
            // =============================================
            function setupPasswordToggle(passwordInputId, toggleButtonId) {
                const toggleButton = document.getElementById(toggleButtonId);
                const passwordInput = document.getElementById(passwordInputId);

                if (toggleButton && passwordInput) {
                    toggleButton.addEventListener('click', function() {
                        const type = passwordInput.getAttribute('type') === 'password' ? 'text' :
                            'password';
                        passwordInput.setAttribute('type', type);

                        const icon = this.querySelector('i');
                        if (type === 'password') {
                            icon.className = 'bi bi-eye';
                        } else {
                            icon.className = 'bi bi-eye-slash';
                        }
                    });
                }
            }

            setupPasswordToggle('password', 'togglePassword');
            setupPasswordToggle('password_confirmation', 'toggleConfirmPassword');

            // =============================================
            // 4. VALIDACIÓN DE CONTRASEÑA EN TIEMPO REAL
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
            }

            function updateRequirement(elementId, isValid) {
                const element = document.getElementById(elementId);
                if (element) {
                    const icon = element.querySelector('i');
                    if (isValid) {
                        element.classList.add('valid');
                        icon.className = 'bi bi-check-circle-fill';
                    } else {
                        element.classList.remove('valid');
                        icon.className = 'bi bi-circle';
                    }
                }
            }

            function validatePasswordMatch() {
                const password = passwordInput.value;
                const confirmPassword = confirmPasswordInput.value;

                if (confirmPassword.length > 0 && password !== confirmPassword) {
                    passwordMatchError.innerHTML =
                        '<i class="bi bi-exclamation-circle"></i> Las contraseñas no coinciden';
                } else {
                    passwordMatchError.innerHTML = '';
                }
            }

            // =============================================
            // 5. MANEJO DEL ENVÍO
            // =============================================
            const form = document.getElementById('createUserForm');
            const submitButton = document.getElementById('submitButton');
            const submitText = document.getElementById('submitText');

            form.addEventListener('submit', function(e) {
                // ✅ VALIDAR NOMBRE
                const nameValue = nameInput.value.trim();
                if (nameValue.length < 2) {
                    e.preventDefault();
                    nameError.style.display = 'flex';
                    nameInput.classList.add('is-invalid');
                    nameInput.focus();
                    return;
                }

                // ✅ VALIDAR EMAIL
                const emailValue = emailInput.value.trim();
                const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

                if (!emailRegex.test(emailValue)) {
                    e.preventDefault();
                    emailError.style.display = 'flex';
                    emailInput.classList.add('is-invalid');
                    emailInput.focus();
                    return;
                }

                // ✅ VALIDAR CONTRASEÑA
                const password = passwordInput.value;
                const confirmPassword = confirmPasswordInput.value;

                const lengthValid = password.length >= 8;
                const uppercaseValid = /[A-Z]/.test(password);
                const lowercaseValid = /[a-z]/.test(password);
                const numberValid = /[0-9]/.test(password);
                const specialValid = /[@$!%*?&]/.test(password);
                const passwordsMatch = password === confirmPassword;

                if (!(lengthValid && uppercaseValid && lowercaseValid && numberValid && specialValid &&
                        passwordsMatch)) {
                    e.preventDefault();
                    alert(
                        'Por favor, completa todos los requisitos de la contraseña y asegúrate de que coincidan.'
                    );
                    return;
                }

                // ✅ Si todo está bien, mostrar loading
                submitButton.classList.add('loading');
                submitText.textContent = 'Creando...';
            });

            // Si hay errores del servidor, restaurar el botón
            @if ($errors->any())
                submitButton.classList.remove('loading');
                submitText.textContent = 'Crear Usuario';
            @endif

            // Enfocar el campo de nombre si está vacío
            if (nameInput && !nameInput.value) {
                nameInput.focus();
            }
        });
    </script>
@endsection
