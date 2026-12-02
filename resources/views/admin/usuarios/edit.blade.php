{{-- resources/views/admin/usuarios/edit.blade.php --}}
@extends('layouts.admin')

@section('title', 'Editar Usuario - EtnoVox Admin')

@section('content')
    <div class="edit-user-wrapper">
        {{-- Header --}}
        <div class="edit-user-header">
            <a href="{{ route('admin.usuarios.index') }}" class="btn-back-link">
                <i class="bi bi-arrow-left"></i>
                <span>Volver a usuarios</span>
            </a>
            <div class="edit-user-title-wrapper">
                <h1 class="edit-user-title">
                    <i class="bi bi-pencil-square"></i>
                    Editar Usuario
                </h1>
                <span class="edit-user-hint">Editando a: <strong>{{ $user->name }}</strong></span>
            </div>
        </div>

        {{-- Formulario --}}
        <form method="POST" action="{{ route('admin.usuarios.update', $user) }}" class="edit-user-form" id="editUserForm"
            novalidate>
            @csrf
            @method('PUT')

            {{-- Campos del formulario --}}
            <div class="form-card">
                {{-- NOMBRE --}}
                <div class="form-group">
                    <label for="name" class="form-label">
                        <i class="bi bi-person"></i>
                        Nombre completo <span class="text-danger">*</span>
                    </label>
                    <input type="text" id="name" name="name"
                        class="form-input @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}"
                        required autofocus placeholder="Ej. Pedro Santiago Domínguez" minlength="2" maxlength="255">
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
                        class="form-input @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}"
                        required placeholder="nombre@dominio.com">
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

                {{-- ROL --}}
                <div class="form-group">
                    <label for="role_id" class="form-label">
                        <i class="bi bi-person-badge"></i>
                        Rol de usuario <span class="text-danger">*</span>
                    </label>
                    <select id="role_id" name="role_id" class="form-select @error('role_id') is-invalid @enderror">
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}"
                                {{ old('role_id', $user->role_id) == $role->id ? 'selected' : '' }}>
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

                {{-- CONTRASEÑA (opcional) --}}
                <div class="form-group">
                    <label for="password" class="form-label">
                        <i class="bi bi-lock"></i>
                        Nueva contraseña
                        <span class="label-hint">(dejar en blanco para no cambiar)</span>
                    </label>
                    <div class="password-input-wrapper">
                        <input type="password" id="password" name="password"
                            class="form-input @error('password') is-invalid @enderror"
                            placeholder="Ingresa nueva contraseña o deja en blanco" maxlength="30"
                            onkeydown="if(event.key === ' ') event.preventDefault();" onpaste="event.preventDefault();"
                            ondrop="event.preventDefault();">
                        <button type="button" class="toggle-password-btn" id="togglePassword"
                            aria-label="Mostrar contraseña">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>

                    {{-- REQUISITOS DE CONTRASEÑA --}}
                    <div class="password-requirements" id="passwordRequirements" style="display: none;">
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
                        Confirmar nueva contraseña
                    </label>
                    <div class="password-input-wrapper">
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            class="form-input @error('password_confirmation') is-invalid @enderror"
                            placeholder="Repite la nueva contraseña" maxlength="30"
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
            </div>

            {{-- INFORMACIÓN ADICIONAL (solo lectura) --}}
            <div class="info-box">
                <div class="info-box-header">
                    <i class="bi bi-info-circle"></i>
                    <span>Información del usuario</span>
                </div>
                <div class="info-box-body">
                    <div class="info-box-row">
                        <span class="info-box-label">ID</span>
                        <span class="info-box-value">#{{ $user->id }}</span>
                    </div>
                    <div class="info-box-row">
                        <span class="info-box-label">Registrado</span>
                        <span class="info-box-value">{{ $user->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="info-box-row">
                        <span class="info-box-label">Plan</span>
                        <span class="info-box-value">
                            @if ($user->hasActiveSubscription())
                                <span class="badge-status badge-active">
                                    <i class="bi bi-star-fill"></i> {{ $user->subscription->plan->name }}
                                </span>
                            @else
                                <span class="badge-status badge-freemium">
                                    <i class="bi bi-box"></i> Freemium
                                </span>
                            @endif
                        </span>
                    </div>
                    <div class="info-box-row">
                        <span class="info-box-label">Estado</span>
                        <span class="info-box-value">
                            @if ($user->isSuspended())
                                <span class="badge-status badge-suspended">
                                    <i class="bi bi-slash-circle"></i> Suspendido
                                </span>
                            @else
                                <span class="badge-status badge-active">
                                    <i class="bi bi-check-circle-fill"></i> Activo
                                </span>
                            @endif
                        </span>
                    </div>
                    @if ($user->isSuspended())
                        <div class="info-box-row">
                            <span class="info-box-label">Motivo suspensión</span>
                            <span class="info-box-value" style="color: #f87171;">
                                {{ $user->suspension_reason ?? 'Sin motivo especificado' }}
                            </span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Acciones del formulario --}}
            <div class="form-actions">
                <a href="{{ route('admin.usuarios.index') }}" class="btn-cancel">
                    <i class="bi bi-x"></i>
                    Cancelar
                </a>
                <button type="submit" class="btn-submit" id="submitButton">
                    <i class="bi bi-save"></i>
                    <span id="submitText">Guardar Cambios</span>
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
                // Expresión regular para validar email (mismo que Laravel)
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
            const passwordRequirements = document.getElementById('passwordRequirements');

            // Mostrar requisitos solo cuando se empiece a escribir
            if (passwordInput) {
                passwordInput.addEventListener('focus', function() {
                    if (this.value.length > 0) {
                        passwordRequirements.classList.add('show');
                    }
                });

                passwordInput.addEventListener('input', function() {
                    const value = this.value;

                    if (value.length > 0) {
                        passwordRequirements.classList.add('show');
                        validatePasswordRequirements();
                    } else {
                        passwordRequirements.classList.remove('show');
                        // Resetear requisitos
                        document.querySelectorAll('.requirement-item').forEach(function(item) {
                            item.classList.remove('valid');
                            const icon = item.querySelector('i');
                            icon.className = 'bi bi-circle';
                        });
                    }
                });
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
            const form = document.getElementById('editUserForm');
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

                // ✅ VALIDAR CONTRASEÑA (solo si se está cambiando)
                const password = passwordInput.value;
                const confirmPassword = confirmPasswordInput.value;

                if (password.length > 0 || confirmPassword.length > 0) {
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
                }

                // ✅ Si todo está bien, mostrar loading
                submitButton.classList.add('loading');
                submitText.textContent = 'Guardando...';
            });

            // Si hay errores del servidor, restaurar el botón
            @if ($errors->any())
                submitButton.classList.remove('loading');
                submitText.textContent = 'Guardar Cambios';
            @endif

            // Si la contraseña tiene errores del servidor, mostrar requisitos
            @if ($errors->has('password'))
                passwordRequirements.classList.add('show');
            @endif
        });
    </script>
@endsection
