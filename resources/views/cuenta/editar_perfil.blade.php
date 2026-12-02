@extends('layouts.base')
@section('title', 'Editar Perfil | EtnoVox')
@section('contenido')
    <div class="settings-wrapper">
        <a href="{{ route('admin_cuenta') }}" class="btn-circle-back" aria-label="Volver a cuenta">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
        </a>
        <h1 class="settings-title">Editar información personal</h1>

        {{-- NOTIFICACIONES --}}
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

        <form method="POST" action="{{ route('profile.update') }}" class="auth-form settings-form" id="profileForm">
            @csrf
            @method('PATCH')

            {{-- NOMBRE --}}
            <div class="input-group">
                <label for="name">Nombre completo</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', Auth::user()->name) }}"
                    required
                    autofocus
                    placeholder="Ej. Pedro Santiago Domínguez"
                    class="@error('name') is-invalid @enderror"
                >
                @error('name')
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- EMAIL --}}
            <div class="input-group">
                <label for="email">Correo electrónico</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', Auth::user()->email) }}"
                    required
                    placeholder="nombre@dominio.com"
                    class="@error('email') is-invalid @enderror"
                >
                @error('email')
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                    </div>
                @enderror
                <small style="color: var(--text-muted); font-size: 12px; margin-top: 4px;">
                    Si cambias tu email, deberás verificarlo nuevamente.
                </small>
            </div>

            {{-- ACCIONES --}}
            <div class="settings-actions">
                <a href="{{ route('admin_cuenta') }}" class="btn-text">Cancelar</a>
                <button type="submit" class="btn btn-auth-primary" id="btnSaveProfile">
                    <span id="btnSaveText">Guardar perfil</span>
                </button>
            </div>
        </form>

        {{-- ============================================
        SECCIÓN DE ELIMINAR CUENTA (opcional)
        ============================================ --}}
        <hr style="border-color: var(--border-color); margin: 40px 0 24px;">

        <h2 style="font-family: 'Montserrat', sans-serif; font-size: 20px; color: #f87171; margin-bottom: 12px;">
            <i class="bi bi-exclamation-triangle-fill"></i> Zona peligrosa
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
                <input
                    type="password"
                    id="delete_password"
                    name="password"
                    required
                    placeholder="Ingresa tu contraseña actual"
                >
                @error('password')
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                    </div>
                @enderror
            </div>

            <button type="submit" class="btn" style="background: #dc2626; color: #ffffff; border: none; border-radius: 8px; padding: 12px 24px; font-weight: 700; cursor: pointer; transition: all 0.2s ease; width: 100%;">
                <i class="bi bi-trash3"></i> Eliminar cuenta permanentemente
            </button>
        </form>
    </div>

    {{-- SCRIPTS --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // =============================================
            // 1. VALIDACIÓN EN TIEMPO REAL DEL EMAIL
            // =============================================
            const emailInput = document.getElementById('email');

            if (emailInput) {
                const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

                emailInput.addEventListener('blur', function() {
                    const value = this.value.trim();
                    const existingError = this.closest('.input-group').querySelector('.client-error');

                    if (value && !emailRegex.test(value)) {
                        if (!this.closest('.input-group').querySelector('.error-message:not(.client-error)')) {
                            if (!existingError) {
                                const errorDiv = document.createElement('div');
                                errorDiv.className = 'error-message client-error';
                                errorDiv.innerHTML =
                                    '<i class="fas fa-exclamation-circle"></i> Por favor, ingresa un correo electrónico válido';
                                this.closest('.input-group').appendChild(errorDiv);
                            }
                        }
                    } else {
                        if (existingError) existingError.remove();
                    }
                });

                emailInput.addEventListener('input', function() {
                    const clientError = this.closest('.input-group').querySelector('.client-error');
                    if (clientError) clientError.remove();
                });
            }

            // =============================================
            // 2. VALIDACIÓN DEL NOMBRE
            // =============================================
            const nameInput = document.getElementById('name');

            if (nameInput) {
                nameInput.addEventListener('blur', function() {
                    const value = this.value.trim();
                    const existingError = this.closest('.input-group').querySelector('.client-error');

                    if (value && value.length < 2) {
                        if (!existingError) {
                            const errorDiv = document.createElement('div');
                            errorDiv.className = 'error-message client-error';
                            errorDiv.innerHTML =
                                '<i class="fas fa-exclamation-circle"></i> El nombre debe tener al menos 2 caracteres';
                            this.closest('.input-group').appendChild(errorDiv);
                        }
                    } else {
                        if (existingError) existingError.remove();
                    }
                });

                nameInput.addEventListener('input', function() {
                    const clientError = this.closest('.input-group').querySelector('.client-error');
                    if (clientError) clientError.remove();
                });
            }

            // =============================================
            // 3. MANEJO DEL ENVÍO DEL FORMULARIO DE PERFIL
            // =============================================
            const profileForm = document.getElementById('profileForm');
            const btnSaveProfile = document.getElementById('btnSaveProfile');
            const btnSaveText = document.getElementById('btnSaveText');

            if (profileForm) {
                profileForm.addEventListener('submit', function(e) {
                    // Validar email
                    const email = emailInput.value.trim();
                    const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

                    if (!email) {
                        e.preventDefault();
                        showFieldError(emailInput, 'El correo electrónico es obligatorio');
                        return;
                    }

                    if (!emailRegex.test(email)) {
                        e.preventDefault();
                        showFieldError(emailInput, 'Por favor, ingresa un correo electrónico válido');
                        return;
                    }

                    // Validar nombre
                    const name = nameInput.value.trim();
                    if (!name || name.length < 2) {
                        e.preventDefault();
                        showFieldError(nameInput, 'El nombre debe tener al menos 2 caracteres');
                        return;
                    }

                    // Mostrar loading
                    btnSaveProfile.classList.add('loading');
                    btnSaveText.textContent = 'GUARDANDO...';
                });
            }

            // =============================================
            // 4. FUNCIÓN PARA MOSTRAR ERRORES
            // =============================================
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
                }, { once: true });
            }

            // =============================================
            // 5. MANEJO DE ERRORES DEL SERVIDOR
            // =============================================
            @if ($errors->any())
                btnSaveProfile.classList.remove('loading');
                btnSaveText.textContent = 'Guardar perfil';
            @endif

            // =============================================
            // 6. ENFOCAR EL PRIMER CAMPO CON ERROR
            // =============================================
            @if ($errors->has('name'))
                document.getElementById('name').focus();
            @elseif ($errors->has('email'))
                document.getElementById('email').focus();
            @endif

        });
    </script>

    {{-- ESTILOS ADICIONALES --}}
    <style>
        /* Ajustes para el botón de eliminar cuenta */
        .settings-wrapper .btn[style*="background: #dc2626"]:hover {
            background: #b91c1c !important;
            transform: scale(1.02);
        }

        .settings-wrapper hr {
            opacity: 0.3;
        }

        /* Ajuste para el input de eliminar cuenta */
        #delete_password {
            background-color: var(--bg-card);
            border: 1px solid var(--border-color);
            color: var(--text-main);
            border-radius: 4px;
            padding: 14px;
            font-size: 16px;
            transition: all 0.2s ease;
            width: 100%;
        }

        #delete_password:hover {
            border-color: var(--text-main);
        }

        #delete_password:focus {
            outline: none;
            border-color: var(--text-main);
            background-color: var(--bg-base);
            border-width: 2px;
            padding: 13px;
        }
    </style>
@endsection