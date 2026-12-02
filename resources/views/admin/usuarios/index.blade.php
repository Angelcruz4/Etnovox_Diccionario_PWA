{{-- resources/views/admin/usuarios/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Usuarios - EtnoVox Admin')

@section('content')
    <div class="admin-wrapper">
        {{-- NOTIFICACIONES DE ÉXITO, ERROR, ADVERTENCIA E INFORMACIÓN --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible" role="alert">
                <div class="alert-content">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>{{ session('success') }}</span>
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

        @if (session('warning'))
            <div class="alert alert-warning alert-dismissible" role="alert">
                <div class="alert-content">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <span>{{ session('warning') }}</span>
                </div>
                <button type="button" class="alert-close" onclick="this.parentElement.remove()">
                    <i class="bi bi-x"></i>
                </button>
            </div>
        @endif

        @if (session('info'))
            <div class="alert alert-info alert-dismissible" role="alert">
                <div class="alert-content">
                    <i class="bi bi-info-circle-fill"></i>
                    <span>{{ session('info') }}</span>
                </div>
                <button type="button" class="alert-close" onclick="this.parentElement.remove()">
                    <i class="bi bi-x"></i>
                </button>
            </div>
        @endif

        {{-- Header con estadísticas --}}
        <div class="users-header">
            <div class="users-header-left">
                <h1 class="users-title">Usuarios</h1>
                <span class="users-total">{{ $users->total() }} registrados</span>
            </div>
            <a href="{{ route('admin.usuarios.create') }}" class="btn-primary-action">
                <i class="bi bi-person-plus"></i>
                <span>Nuevo Usuario</span>
            </a>
        </div>

        {{-- Filtros en tiempo real --}}
        <div class="filters-container" id="filtersContainer">
            <div class="filters-grid">
                {{-- Buscador --}}
                <div class="filter-group">
                    <div class="filter-input-wrapper">
                        <i class="bi bi-search filter-icon"></i>
                        <input type="text" id="filterSearch" class="filter-input"
                            placeholder="Buscar por nombre o email..." value="{{ request('search') }}" autocomplete="off">
                        <button type="button" id="clearSearch" class="filter-clear"
                            style="display: {{ request('search') ? 'flex' : 'none' }};">
                            <i class="bi bi-x"></i>
                        </button>
                    </div>
                </div>

                {{-- Select de Roles --}}
                <div class="filter-group">
                    <div class="filter-select-wrapper">
                        <i class="bi bi-person-badge filter-icon"></i>
                        <select id="filterRole" class="filter-select">
                            <option value="">Todos los roles</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role->slug }}" {{ request('role') == $role->slug ? 'selected' : '' }}>
                                    {{ $role->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- ✅ Select de Estado DINÁMICO basado en planes --}}
                <div class="filter-group">
                    <div class="filter-select-wrapper">
                        <i class="bi bi-filter-circle filter-icon"></i>
                        <select id="filterStatus" class="filter-select">
                            <option value="">Todos los planes</option>

                            {{-- Planes activos (excepto Freemium si existe) --}}
                            @foreach ($planes as $plan)
                                @if ($plan->slug !== 'freemium' && $plan->is_active)
                                    <option value="{{ $plan->slug }}"
                                        {{ request('status') == $plan->slug ? 'selected' : '' }}>
                                        {{ $plan->name }}
                                    </option>
                                @endif
                            @endforeach

                            {{-- Opción Freemium (siempre visible) --}}
                            <option value="freemium" {{ request('status') == 'freemium' ? 'selected' : '' }}>Freemium
                            </option>

                            {{-- Opción Suspendidos --}}
                            <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspendidos
                            </option>
                        </select>
                    </div>
                </div>

                {{-- Botón limpiar filtros --}}
                <button type="button" id="clearFilters" class="btn-clear-filters">
                    <i class="bi bi-arrow-counterclockwise"></i>
                    <span>Limpiar</span>
                </button>
            </div>

            {{-- Filtros activos --}}
            <div class="active-filters" id="activeFilters">
                @if (request('search'))
                    <span class="active-filter-tag">
                        <span class="active-filter-label">Búsqueda:</span>
                        <span class="active-filter-value">{{ request('search') }}</span>
                        <button type="button" class="active-filter-remove" data-filter="search">
                            <i class="bi bi-x"></i>
                        </button>
                    </span>
                @endif
                @if (request('role'))
                    <span class="active-filter-tag">
                        <span class="active-filter-label">Rol:</span>
                        <span
                            class="active-filter-value">{{ $roles->where('slug', request('role'))->first()->name ?? request('role') }}</span>
                        <button type="button" class="active-filter-remove" data-filter="role">
                            <i class="bi bi-x"></i>
                        </button>
                    </span>
                @endif
                @if (request('status'))
                    <span class="active-filter-tag">
                        <span class="active-filter-label">Plan:</span>
                        <span class="active-filter-value">
                            @php
                                $statusLabel = '';
                                if (request('status') === 'freemium') {
                                    $statusLabel = 'Freemium';
                                } elseif (request('status') === 'suspended') {
                                    $statusLabel = 'Suspendidos';
                                } else {
                                    $plan = $planes->where('slug', request('status'))->first();
                                    $statusLabel = $plan ? $plan->name : request('status');
                                }
                            @endphp
                            {{ $statusLabel }}
                        </span>
                        <button type="button" class="active-filter-remove" data-filter="status">
                            <i class="bi bi-x"></i>
                        </button>
                    </span>
                @endif
            </div>
        </div>

        {{-- Tabla de usuarios --}}
        <div class="table-container">
            <div class="table-wrapper">
                <table class="users-table">
                    <thead>
                        <tr>
                            <th class="col-user">Usuario</th>
                            <th class="col-email">Email</th>
                            <th class="col-role">Rol</th>
                            <th class="col-plan">Plan</th>
                            <th class="col-status">Estado</th>
                            <th class="col-usage">Traducciones</th>
                            <th class="col-actions">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td class="col-user">
                                    <div class="user-cell">
                                        <div class="user-avatar">
                                            @if ($user->avatar)
                                                <img src="{{ $user->avatar }}" alt="Foto de perfil" class="user-avatar">
                                            @else
                                                <span class="profile-initials">{{ Str::limit($user->name, 2, '') }}</span>
                                            @endif
                                        </div>
                                        <span class="user-name">{{ $user->name }}</span>
                                    </div>
                                </td>
                                <td class="col-email">
                                    <span class="user-email">{{ $user->email }}</span>
                                </td>
                                <td class="col-role">
                                    <span class="badge-role">{{ $user->role->name ?? 'Sin rol' }}</span>
                                </td>
                                <td class="col-plan">
                                    @if ($user->isSuspended())
                                        <span class="badge-plan badge-suspended">
                                            <i class="bi bi-slash-circle"></i> Suspendido
                                        </span>
                                    @elseif($user->hasActiveSubscription())
                                        @php $plan = $user->subscription->plan; @endphp
                                        @if ($plan)
                                            <span class="badge-plan badge-pro">
                                                <i class="bi bi-star-fill"></i> {{ $plan->name }}
                                                @if ($plan->trashed())
                                                    <span class="badge-deleted" style="background: rgba(248, 113, 113, 0.15); color: #f87171; font-size: 9px; padding: 2px 8px; border-radius: 12px; border: 1px solid rgba(248, 113, 113, 0.2); margin-left: 4px; font-weight: 600;">
                                                        Eliminado
                                                    </span>
                                                @endif
                                                @else
                                                    <span class="badge-plan badge-freemium" style="color: #f87171;">
                                                        <i class="bi bi-exclamation-triangle"></i> Plan no disponible
                                                    </span>
                                                @endif
                                        </span>
                                    @else
                                        <span class="badge-plan badge-freemium">
                                            <i class="bi bi-box"></i> Freemium
                                        </span>
                                    @endif
                                </td>
                                <td class="col-status">
                                    @if ($user->isSuspended())
                                        <span class="status-badge status-blocked">
                                            <i class="bi bi-lock-fill"></i> Bloqueado
                                        </span>
                                    @else
                                        <span class="status-badge status-active">
                                            <i class="bi bi-check-circle-fill"></i> Activo
                                        </span>
                                    @endif
                                </td>
                                <td class="col-usage">
                                    @php
                                        $voice = $user->translationUsage()->where('type', 'voice')->first();
                                        $text = $user->translationUsage()->where('type', 'text')->first();
                                    @endphp
                                    <div class="usage-stats">
                                        <span class="usage-item">
                                            <i class="bi bi-mic"></i>
                                            Voz: {{ $voice->used ?? 0 }}/{{ $voice->limit ?? 0 }}
                                        </span>
                                        <span class="usage-item">
                                            <i class="bi bi-pencil"></i>
                                            Texto: {{ $text->used ?? 0 }}/{{ $text->limit ?? 0 }}
                                        </span>
                                    </div>
                                </td>
                                <td class="col-actions">
                                    <div class="actions-dropdown">
                                        <button class="btn-actions-toggle" data-user="{{ $user->id }}">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>
                                        <div class="actions-menu" id="actionsMenu{{ $user->id }}">
                                            <a href="{{ route('admin.usuarios.show', $user->id) }}" class="action-item">
                                                <i class="bi bi-eye"></i> Ver
                                            </a>
                                            <a href="{{ route('admin.usuarios.edit', $user->id) }}" class="action-item">
                                                <i class="bi bi-pencil"></i> Editar
                                            </a>

                                            @if ($user->hasActiveSubscription())
                                                @php 
                                                    $plan = $user->subscription->plan; 
                                                @endphp
                                                <form method="POST" action="{{ route('admin.usuarios.cancel-subscription', $user) }}" class="action-form">
                                                    @csrf
                                                    <button type="submit" class="action-item action-warning"
                                                        onclick="return confirm('¿Cancelar suscripción de este usuario?');">
                                                        <i class="bi bi-x-circle"></i> Cancelar
                                                        @if ($plan)
                                                            {{ $plan->name }}
                                                        @else
                                                            suscripción (plan no disponible)
                                                        @endif
                                                    </button>
                                                </form>
                                            @endif

                                            @if ($user->isSuspended())
                                                <form method="POST"
                                                    action="{{ route('admin.usuarios.unsuspend', $user) }}"
                                                    class="action-form">
                                                    @csrf
                                                    <button type="submit" class="action-item action-success">
                                                        <i class="bi bi-check-circle"></i> Reactivar
                                                    </button>
                                                </form>
                                            @elseif($user->id !== auth()->id())
                                                <form method="POST"
                                                    action="{{ route('admin.usuarios.suspend', $user) }}"
                                                    class="action-form">
                                                    @csrf
                                                    <input type="hidden" name="reason"
                                                        value="Suspendido por administrador">
                                                    <button type="submit" class="action-item action-danger"
                                                        onclick="return confirm('¿Suspender este usuario?');">
                                                        <i class="bi bi-slash-circle"></i> Suspender
                                                    </button>
                                                </form>
                                            @endif

                                            {{--  BOTÓN ELIMINAR - SOLO SI ESTÁ SUSPENDIDO --}}
                                            @if ($user->id !== auth()->id() && !$user->isAdmin() && $user->isSuspended())
                                                <form method="POST"
                                                    action="{{ route('admin.usuarios.destroy', $user) }}"
                                                    class="action-form"
                                                    onsubmit="return confirm('¿ELIMINAR PERMANENTEMENTE este usuario? Esta acción no se puede deshacer.');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="action-item action-destroy" style="color: #ef4444;">
                                                        <i class="bi bi-trash3"></i> Eliminar
                                                    </button>
                                                </form>
                                            @elseif($user->id !== auth()->id() && !$user->isAdmin() && !$user->isSuspended())
                                                {{--  BOTÓN DESHABILITADO (no suspendido) --}}
                                                <button type="button" class="action-item action-destroy" disabled
                                                    style="opacity: 0.5; cursor: not-allowed;"
                                                    title="Primero debes suspender al usuario para poder eliminarlo">
                                                    <i class="bi bi-trash3"></i> Eliminar (requiere suspensión)
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="empty-state">
                                    <i class="bi bi-people"></i>
                                    <p>No se encontraron usuarios</p>
                                    <span class="empty-hint">Intenta con otros filtros</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Paginación --}}
            <div class="pagination-container">
                <div class="pagination-info">
                    <i class="bi bi-info-circle"></i>
                    <span>
                        Mostrando
                        <strong>{{ $users->firstItem() ?? 0 }}</strong> -
                        <strong>{{ $users->lastItem() ?? 0 }}</strong>
                        de <strong>{{ $users->total() }}</strong> usuarios
                    </span>
                </div>
                <div class="pagination-controls">
                    {{ $users->onEachSide(1)->links('vendor.pagination.custom') }}
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // ============================================
            // 1. FILTROS EN TIEMPO REAL
            // ============================================

            const searchInput = document.getElementById('filterSearch');
            const roleSelect = document.getElementById('filterRole');
            const statusSelect = document.getElementById('filterStatus');
            const clearSearchBtn = document.getElementById('clearSearch');
            const clearFiltersBtn = document.getElementById('clearFilters');

            let filterTimeout = null;

            function applyFilters() {
                const params = new URLSearchParams(window.location.search);
                const search = searchInput.value.trim();
                const role = roleSelect.value;
                const status = statusSelect.value;

                if (search) {
                    params.set('search', search);
                } else {
                    params.delete('search');
                }

                if (role) {
                    params.set('role', role);
                } else {
                    params.delete('role');
                }

                if (status) {
                    params.set('status', status);
                } else {
                    params.delete('status');
                }

                window.location.href = window.location.pathname + '?' + params.toString();
            }

            // Buscador con debounce
            searchInput.addEventListener('input', function() {
                clearSearchBtn.style.display = this.value ? 'flex' : 'none';

                clearTimeout(filterTimeout);
                filterTimeout = setTimeout(applyFilters, 400);
            });

            // Selects - aplicar al cambiar
            roleSelect.addEventListener('change', applyFilters);
            statusSelect.addEventListener('change', applyFilters);

            // Limpiar búsqueda
            clearSearchBtn.addEventListener('click', function() {
                searchInput.value = '';
                this.style.display = 'none';
                applyFilters();
            });

            // Limpiar todos los filtros
            clearFiltersBtn.addEventListener('click', function() {
                searchInput.value = '';
                roleSelect.value = '';
                statusSelect.value = '';
                clearSearchBtn.style.display = 'none';
                applyFilters();
            });

            // Eliminar filtro individual
            document.querySelectorAll('.active-filter-remove').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    const filter = this.dataset.filter;

                    if (filter === 'search') {
                        searchInput.value = '';
                        clearSearchBtn.style.display = 'none';
                    } else if (filter === 'role') {
                        roleSelect.value = '';
                    } else if (filter === 'status') {
                        statusSelect.value = '';
                    }

                    applyFilters();
                });
            });

            // ============================================
            // 2. DROPDOWN DE ACCIONES (CON POSICIÓN FIJA)
            // ============================================

            document.querySelectorAll('.btn-actions-toggle').forEach(function(btn) {
                btn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const menu = document.getElementById('actionsMenu' + this.dataset.user);

                    // Cerrar otros menús
                    document.querySelectorAll('.actions-menu.show').forEach(function(m) {
                        if (m !== menu) {
                            m.classList.remove('show');
                        }
                    });

                    // Obtener posición del botón
                    const rect = this.getBoundingClientRect();

                    // Posicionar el menú: abajo del botón, alineado a la izquierda
                    // Si no hay espacio abajo, se coloca arriba
                    const menuHeight = 200; // Altura aproximada del menú
                    const spaceBelow = window.innerHeight - rect.bottom;
                    const topPosition = spaceBelow > menuHeight ?
                        rect.bottom + 8 :
                        rect.top - menuHeight - 8;

                    // Asegurar que no se salga de la pantalla a los lados
                    const leftPosition = Math.min(
                        rect.left - 20,
                        window.innerWidth - 200
                    );

                    menu.style.top = Math.max(10, topPosition) + 'px';
                    menu.style.left = Math.max(10, leftPosition) + 'px';

                    menu.classList.toggle('show');
                });
            });

            // Cerrar dropdowns al hacer clic fuera
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.actions-dropdown')) {
                    document.querySelectorAll('.actions-menu.show').forEach(function(menu) {
                        menu.classList.remove('show');
                    });
                }
            });

            // Cerrar dropdowns al hacer scroll
            window.addEventListener('scroll', function() {
                document.querySelectorAll('.actions-menu.show').forEach(function(menu) {
                    menu.classList.remove('show');
                });
            });

            // Cerrar dropdowns al redimensionar
            window.addEventListener('resize', function() {
                document.querySelectorAll('.actions-menu.show').forEach(function(menu) {
                    menu.classList.remove('show');
                });
            });
        });
    </script>
@endsection
