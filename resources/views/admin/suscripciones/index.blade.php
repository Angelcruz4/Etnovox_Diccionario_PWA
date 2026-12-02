{{-- resources/views/admin/suscripciones/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Suscripciones - EtnoVox Admin')

@section('content')
    <div class="admin-wrapper">
        {{-- NOTIFICACIONES --}}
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

        {{-- Header --}}
        <div class="users-header">
            <div class="users-header-left">
                <h1 class="users-title">Suscripciones</h1>
                <span class="users-total">{{ $subscriptions->total() }} suscripciones</span>
            </div>
            <div class="users-header-right">
                <a href="{{ route('admin.suscripciones.export', request()->query()) }}" class="btn-export-pdf"
                    target="_blank">
                    <i class="bi bi-filetype-pdf"></i> Exportar PDF
                </a>
            </div>
        </div>

        {{-- Filtros en tiempo real --}}
        <div class="filters-container" id="filtersContainer">
            <div class="filters-grid">
                {{-- Buscador --}}
                <div class="filter-group">
                    <div class="filter-input-wrapper">
                        <i class="bi bi-search filter-icon"></i>
                        <input type="text" id="filterSearch" class="filter-input"
                            placeholder="Buscar por usuario o email..." value="{{ request('search') }}" autocomplete="off">
                        <button type="button" id="clearSearch" class="filter-clear"
                            style="display: {{ request('search') ? 'flex' : 'none' }};">
                            <i class="bi bi-x"></i>
                        </button>
                    </div>
                </div>

                {{-- Select de Estado --}}
                <div class="filter-group">
                    <div class="filter-select-wrapper">
                        <i class="bi bi-filter-circle filter-icon"></i>
                        <select id="filterStatus" class="filter-select">
                            <option value="">Todos los estados</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Activas</option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Canceladas
                            </option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pendientes
                            </option>
                            <option value="past_due" {{ request('status') == 'past_due' ? 'selected' : '' }}>Vencidas
                            </option>
                        </select>
                    </div>
                </div>

                {{-- Select de Plan --}}
                <div class="filter-group">
                    <div class="filter-select-wrapper">
                        <i class="bi bi-tag filter-icon"></i>
                        <select id="filterPlan" class="filter-select">
                            <option value="">Todos los planes</option>
                            @foreach ($planes as $plan)
                                <option value="{{ $plan->id }}"
                                    {{ request('plan_id') == $plan->id ? 'selected' : '' }}>
                                    {{ $plan->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            {{-- Filtros de fecha con validaciones nativas --}}
            <div class="filters-grid" style="margin-top: 12px;">
                <div class="filter-group">
                    <div class="filter-input-wrapper" style="position: relative;">
                        <i class="bi bi-calendar3 filter-icon"
                            style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--text-muted); z-index: 2; pointer-events: none;"></i>
                        <input type="date" id="filterDateFrom" class="filter-input" 
                            value="{{ request('date_from') }}"
                            max="{{ date('Y-m-d') }}"
                            style="padding-left: 38px; background: var(--bg-base); border: 1px solid var(--border-color); border-radius: 8px; color: var(--text-main); width: 100%; height: 44px; font-size: 14px;"
                            placeholder="Desde">
                    </div>
                </div>
                <div class="filter-group">
                    <div class="filter-input-wrapper" style="position: relative;">
                        <i class="bi bi-calendar3 filter-icon"
                            style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--text-muted); z-index: 2; pointer-events: none;"></i>
                        <input type="date" id="filterDateTo" class="filter-input" 
                            value="{{ request('date_to') }}"
                            max="{{ date('Y-m-d') }}"
                            min="{{ request('date_from') ?? '2000-01-01' }}"
                            style="padding-left: 38px; background: var(--bg-base); border: 1px solid var(--border-color); border-radius: 8px; color: var(--text-main); width: 100%; height: 44px; font-size: 14px;"
                            placeholder="Hasta">
                    </div>
                </div>
                <div class="filter-group" style="grid-column: span 2;">
                    <button type="button" id="clearFilters" class="btn-clear-filters"
                        style="width: 100%; justify-content: center;">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        <span>Limpiar todos los filtros</span>
                    </button>
                </div>
            </div>

            {{-- Mensaje de error de fechas --}}
            <div id="dateError" style="display: none; margin-top: 12px; padding: 10px 16px; background: rgba(248, 113, 113, 0.12); border: 1px solid rgba(248, 113, 113, 0.25); border-radius: 8px; color: #f87171; font-size: 13px; font-weight: 500;">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span id="dateErrorMessage">La fecha de inicio no puede ser mayor que la fecha de fin.</span>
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
                @if (request('status'))
                    <span class="active-filter-tag">
                        <span class="active-filter-label">Estado:</span>
                        <span class="active-filter-value">
                            @switch(request('status'))
                                @case('active')
                                    Activas
                                @break

                                @case('cancelled')
                                    Canceladas
                                @break

                                @case('pending')
                                    Pendientes
                                @break

                                @case('past_due')
                                    Vencidas
                                @break

                                @default
                                    {{ request('status') }}
                            @endswitch
                        </span>
                        <button type="button" class="active-filter-remove" data-filter="status">
                            <i class="bi bi-x"></i>
                        </button>
                    </span>
                @endif
                @if (request('plan_id'))
                    <span class="active-filter-tag">
                        <span class="active-filter-label">Plan:</span>
                        <span
                            class="active-filter-value">{{ $planes->where('id', request('plan_id'))->first()->name ?? request('plan_id') }}</span>
                        <button type="button" class="active-filter-remove" data-filter="plan_id">
                            <i class="bi bi-x"></i>
                        </button>
                    </span>
                @endif
                @if (request('date_from'))
                    <span class="active-filter-tag">
                        <span class="active-filter-label">Desde:</span>
                        <span
                            class="active-filter-value">{{ \Carbon\Carbon::parse(request('date_from'))->format('d/m/Y') }}</span>
                        <button type="button" class="active-filter-remove" data-filter="date_from">
                            <i class="bi bi-x"></i>
                        </button>
                    </span>
                @endif
                @if (request('date_to'))
                    <span class="active-filter-tag">
                        <span class="active-filter-label">Hasta:</span>
                        <span
                            class="active-filter-value">{{ \Carbon\Carbon::parse(request('date_to'))->format('d/m/Y') }}</span>
                        <button type="button" class="active-filter-remove" data-filter="date_to">
                            <i class="bi bi-x"></i>
                        </button>
                    </span>
                @endif
            </div>
        </div>

        {{-- Tabla de suscripciones --}}
        <div class="table-container">
            <div class="table-wrapper">
                <table class="subscriptions-table">
                    <thead>
                        <tr>
                            <th class="col-user">Usuario</th>
                            <th class="col-plan">Plan</th>
                            <th class="col-status">Estado</th>
                            <th class="col-dates">Fechas</th>
                            <th class="col-amount">Pagó</th>
                            <th class="col-actions">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($subscriptions as $sub)
                            @php
                                // ✅ Obtener el precio de la primera transacción aprobada de esta suscripción
                                $transaction = $sub->transactions()->where('status', 'approved')->first();
                                $paidPrice = $transaction ? $transaction->amount : $sub->plan->price;
                            @endphp
                            <tr>
                                <td class="col-user">
                                    <div class="user-cell">
                                        <div class="user-avatar">
                                            @if ($sub->user->avatar)
                                                <img src="{{ $sub->user->avatar }}" alt="Foto de perfil"
                                                    class="user-avatar">
                                            @else
                                                <span
                                                    class="profile-initials">{{ Str::limit($sub->user->name, 2, '') }}</span>
                                            @endif
                                        </div>
                                        <div>
                                            <span class="user-name">{{ $sub->user->name }}
                                                {{-- ✅ MOSTRAR BADGE SI EL USUARIO ESTÁ ELIMINADO --}}
                                                @if ($sub->user->trashed())
                                                    <span class="badge-deleted"
                                                        style="background: rgba(248, 113, 113, 0.15); color: #f87171; font-size: 10px; padding: 2px 8px; border-radius: 12px; border: 1px solid rgba(248, 113, 113, 0.2); margin-left: 6px; font-weight: 600;">
                                                        Eliminado
                                                    </span>
                                                @endif
                                            </span>
                                            <span class="user-email">{{ $sub->user->email }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="col-plan">
                                    <span class="badge-role">{{ $sub->plan->name }}
                                        {{-- ✅ MOSTRAR BADGE SI EL PLAN ESTÁ ELIMINADO --}}
                                        @if ($sub->plan->trashed())
                                            <span class="badge-deleted"
                                                style="background: rgba(248, 113, 113, 0.15); color: #f87171; font-size: 9px; padding: 2px 8px; border-radius: 12px; border: 1px solid rgba(248, 113, 113, 0.2); margin-left: 4px; font-weight: 600;">
                                                Eliminado
                                            </span>
                                        @endif
                                    </span>
                                </td>
                                <td class="col-status">
                                    <span
                                        class="status-badge {{ $sub->status === 'active'
                                            ? 'status-active'
                                            : ($sub->status === 'pending'
                                                ? 'status-pending'
                                                : ($sub->status === 'past_due'
                                                    ? 'status-past_due'
                                                    : 'status-cancelled')) }}">
                                        <i
                                            class="bi {{ $sub->status === 'active'
                                                ? 'bi-check-circle-fill'
                                                : ($sub->status === 'pending'
                                                    ? 'bi-clock'
                                                    : ($sub->status === 'past_due'
                                                        ? 'bi-exclamation-triangle-fill'
                                                        : 'bi-x-circle-fill')) }}"></i>
                                        @switch($sub->status)
                                            @case('active')
                                                Activa
                                            @break

                                            @case('cancelled')
                                                Cancelada
                                            @break

                                            @case('pending')
                                                Pendiente
                                            @break

                                            @case('past_due')
                                                Vencida
                                            @break

                                            @default
                                                {{ ucfirst($sub->status) }}
                                        @endswitch
                                    </span>
                                </td>
                                <td class="col-dates">
                                    <div class="dates-group">
                                        {{-- Inicio --}}
                                        <span class="date-item">
                                            <span class="date-label">Inicio:</span>
                                            <span class="date-value">
                                                <i class="bi bi-calendar-plus"></i>
                                                {{ $sub->starts_at ? $sub->starts_at->format('d/m/Y') : '-' }}
                                            </span>
                                        </span>

                                        {{-- Vencimiento --}}
                                        <span class="date-item">
                                            <span class="date-label">Vence:</span>
                                            <span class="date-value">
                                                <i class="bi bi-calendar-event"></i>
                                                {{ $sub->expires_at ? $sub->expires_at->format('d/m/Y') : '-' }}
                                                @if ($sub->expires_at && $sub->expires_at->isPast() && $sub->status === 'active')
                                                    <span class="badge-expired">⚠️ Vencida</span>
                                                @endif
                                            </span>
                                        </span>

                                        {{-- Cancelación (solo si existe) --}}
                                        @if ($sub->canceled_at)
                                            <span class="date-item date-cancelled">
                                                <span class="date-label">Canceló:</span>
                                                <span class="date-value">
                                                    <i class="bi bi-calendar-x"></i>
                                                    {{ $sub->canceled_at->format('d/m/Y') }}
                                                </span>
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="col-amount">
                                    <span class="amount-paid">${{ number_format($paidPrice, 2) }}</span>
                                </td>
                                <td class="col-actions">
                                    <div class="actions-dropdown">
                                        <button class="btn-actions-toggle" data-sub="{{ $sub->id }}">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>
                                        <div class="actions-menu" id="actionsMenu{{ $sub->id }}">
                                            <a href="{{ route('admin.usuarios.show', $sub->user_id) }}"
                                                class="action-item">
                                                <i class="bi bi-eye"></i> Ver Usuario
                                            </a>

                                            @if ($sub->status === 'active')
                                                <form method="POST"
                                                    action="{{ route('admin.usuarios.cancel-subscription', $sub->user_id) }}"
                                                    class="action-form">
                                                    @csrf
                                                    <button type="submit" class="action-item action-warning"
                                                        onclick="return confirm('¿Cancelar esta suscripción?');">
                                                        <i class="bi bi-x-circle"></i> Cancelar
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="empty-state">
                                        <i class="bi bi-credit-card"></i>
                                        <p>No hay suscripciones registradas</p>
                                        <span class="empty-hint">Las suscripciones aparecerán aquí cuando los usuarios
                                            contraten un plan</span>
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
                            <strong>{{ $subscriptions->firstItem() ?? 0 }}</strong> -
                            <strong>{{ $subscriptions->lastItem() ?? 0 }}</strong>
                            de <strong>{{ $subscriptions->total() }}</strong> suscripciones
                        </span>
                    </div>
                    <div class="pagination-controls">
                        {{ $subscriptions->onEachSide(1)->links('vendor.pagination.custom') }}
                    </div>
                </div>
            </div>
        </div>

        <style>
            /* ============================================
                                ESTILOS ADICIONALES
                                ============================================ */
            .amount-paid {
                font-weight: 700;
                color: var(--text-main);
                font-size: 14px;
            }

            /* Filtros de fecha - mejorar visibilidad */
            .filter-input-wrapper {
                position: relative;
            }

            .filter-input-wrapper .filter-icon {
                position: absolute;
                left: 12px;
                top: 50%;
                transform: translateY(-50%);
                color: var(--text-muted);
                z-index: 2;
                pointer-events: none;
                font-size: 16px;
            }

            .filter-input-wrapper input[type="date"] {
                padding-left: 38px;
                background: var(--bg-base);
                border: 1px solid var(--border-color);
                border-radius: 8px;
                color: var(--text-main);
                width: 100%;
                height: 44px;
                font-size: 14px;
            }

            .filter-input-wrapper input[type="date"]:focus {
                outline: none;
                border-color: var(--text-main);
                box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.05);
            }

            .filter-input-wrapper input[type="date"]::-webkit-calendar-picker-indicator {
                filter: invert(1);
                cursor: pointer;
                opacity: 0.7;
            }

            .filter-input-wrapper input[type="date"]::-webkit-calendar-picker-indicator:hover {
                opacity: 1;
            }
        </style>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // ============================================
                // 1. FILTROS EN TIEMPO REAL
                // ============================================

                const searchInput = document.getElementById('filterSearch');
                const statusSelect = document.getElementById('filterStatus');
                const planSelect = document.getElementById('filterPlan');
                const dateFromInput = document.getElementById('filterDateFrom');
                const dateToInput = document.getElementById('filterDateTo');
                const clearSearchBtn = document.getElementById('clearSearch');
                const clearFiltersBtn = document.getElementById('clearFilters');
                const dateError = document.getElementById('dateError');
                const dateErrorMessage = document.getElementById('dateErrorMessage');

                let filterTimeout = null;
                let isDateValid = true;

                // ============================================
                // 2. VALIDACIONES DE FECHAS
                // ============================================

                function validateDates() {
                    const dateFrom = dateFromInput.value;
                    const dateTo = dateToInput.value;
                    const today = new Date().toISOString().split('T')[0];

                    let errorMessage = '';
                    let isValid = true;

                    // Limpiar clases de error
                    dateFromInput.classList.remove('invalid');
                    dateToInput.classList.remove('invalid');

                    // Validar: fecha desde no puede ser futura
                    if (dateFrom && dateFrom > today) {
                        errorMessage = 'La fecha de inicio no puede ser una fecha futura.';
                        isValid = false;
                        dateFromInput.classList.add('invalid');
                    }

                    // Validar: fecha hasta no puede ser futura
                    if (dateTo && dateTo > today) {
                        if (!errorMessage) {
                            errorMessage = 'La fecha de fin no puede ser una fecha futura.';
                        }
                        isValid = false;
                        dateToInput.classList.add('invalid');
                    }

                    // Validar: fecha desde no puede ser mayor que fecha hasta
                    if (dateFrom && dateTo && dateFrom > dateTo) {
                        if (!errorMessage) {
                            errorMessage = 'La fecha de inicio no puede ser mayor que la fecha de fin.';
                        } else {
                            errorMessage += ' La fecha de inicio no puede ser mayor que la fecha de fin.';
                        }
                        isValid = false;
                        dateFromInput.classList.add('invalid');
                        dateToInput.classList.add('invalid');
                    }

                    // Mostrar/ocultar mensaje de error
                    if (!isValid) {
                        dateError.style.display = 'block';
                        dateErrorMessage.textContent = errorMessage;
                    } else {
                        dateError.style.display = 'none';
                    }

                    isDateValid = isValid;
                    return isValid;
                }

                // Validar fechas al cambiar
                dateFromInput.addEventListener('change', function() {
                    validateDates();
                });

                dateToInput.addEventListener('change', function() {
                    validateDates();
                });

                // Validar fechas al escribir (para limpiar errores)
                dateFromInput.addEventListener('input', function() {
                    if (dateError.style.display === 'block') {
                        validateDates();
                    }
                });

                dateToInput.addEventListener('input', function() {
                    if (dateError.style.display === 'block') {
                        validateDates();
                    }
                });

                // ============================================
                // 3. FUNCIÓN DE APLICAR FILTROS (MODIFICADA)
                // ============================================

                function applyFilters() {
                    // Validar fechas antes de aplicar filtros
                    if (!validateDates()) {
                        return;
                    }

                    const params = new URLSearchParams(window.location.search);
                    const search = searchInput.value.trim();
                    const status = statusSelect.value;
                    const plan_id = planSelect.value;
                    const date_from = dateFromInput.value;
                    const date_to = dateToInput.value;

                    // Limpiar y establecer parámetros
                    ['search', 'status', 'plan_id', 'date_from', 'date_to'].forEach(key => {
                        params.delete(key);
                    });

                    if (search) params.set('search', search);
                    if (status) params.set('status', status);
                    if (plan_id) params.set('plan_id', plan_id);
                    if (date_from) params.set('date_from', date_from);
                    if (date_to) params.set('date_to', date_to);

                    window.location.href = window.location.pathname + '?' + params.toString();
                }

                // ============================================
                // 4. EVENTOS DE FILTROS
                // ============================================

                // Buscador con debounce
                searchInput.addEventListener('input', function() {
                    clearSearchBtn.style.display = this.value ? 'flex' : 'none';
                    clearTimeout(filterTimeout);
                    filterTimeout = setTimeout(applyFilters, 400);
                });

                // Selects - aplicar al cambiar
                statusSelect.addEventListener('change', applyFilters);
                planSelect.addEventListener('change', applyFilters);

                // Fechas - validar y aplicar
                dateFromInput.addEventListener('change', function() {
                    if (validateDates()) {
                        clearTimeout(filterTimeout);
                        filterTimeout = setTimeout(applyFilters, 300);
                    }
                });

                dateToInput.addEventListener('change', function() {
                    if (validateDates()) {
                        clearTimeout(filterTimeout);
                        filterTimeout = setTimeout(applyFilters, 300);
                    }
                });

                // Limpiar búsqueda
                clearSearchBtn.addEventListener('click', function() {
                    searchInput.value = '';
                    this.style.display = 'none';
                    applyFilters();
                });

                // Limpiar todos los filtros
                clearFiltersBtn.addEventListener('click', function() {
                    searchInput.value = '';
                    statusSelect.value = '';
                    planSelect.value = '';
                    dateFromInput.value = '';
                    dateToInput.value = '';
                    clearSearchBtn.style.display = 'none';
                    dateError.style.display = 'none';
                    dateFromInput.classList.remove('invalid');
                    dateToInput.classList.remove('invalid');
                    applyFilters();
                });

                // Eliminar filtro individual
                document.querySelectorAll('.active-filter-remove').forEach(function(btn) {
                    btn.addEventListener('click', function() {
                        const filter = this.dataset.filter;

                        if (filter === 'search') {
                            searchInput.value = '';
                            clearSearchBtn.style.display = 'none';
                        } else if (filter === 'status') {
                            statusSelect.value = '';
                        } else if (filter === 'plan_id') {
                            planSelect.value = '';
                        } else if (filter === 'date_from') {
                            dateFromInput.value = '';
                            dateFromInput.classList.remove('invalid');
                            validateDates();
                        } else if (filter === 'date_to') {
                            dateToInput.value = '';
                            dateToInput.classList.remove('invalid');
                            validateDates();
                        }

                        applyFilters();
                    });
                });

                // ============================================
                // 5. DROPDOWN DE ACCIONES
                // ============================================

                document.querySelectorAll('.btn-actions-toggle').forEach(function(btn) {
                    btn.addEventListener('click', function(e) {
                        e.stopPropagation();
                        const menu = document.getElementById('actionsMenu' + this.dataset.sub);

                        document.querySelectorAll('.actions-menu.show').forEach(function(m) {
                            if (m !== menu) {
                                m.classList.remove('show');
                            }
                        });

                        const rect = this.getBoundingClientRect();
                        menu.style.top = (rect.bottom + 8) + 'px';
                        menu.style.left = Math.min(rect.left - 20, window.innerWidth - 200) + 'px';

                        menu.classList.toggle('show');
                    });
                });

                document.addEventListener('click', function(e) {
                    if (!e.target.closest('.actions-dropdown')) {
                        document.querySelectorAll('.actions-menu.show').forEach(function(menu) {
                            menu.classList.remove('show');
                        });
                    }
                });

                window.addEventListener('scroll', function() {
                    document.querySelectorAll('.actions-menu.show').forEach(function(menu) {
                        menu.classList.remove('show');
                    });
                });

                window.addEventListener('resize', function() {
                    document.querySelectorAll('.actions-menu.show').forEach(function(menu) {
                        menu.classList.remove('show');
                    });
                });

                // ============================================
                // 6. VALIDACIÓN INICIAL
                // ============================================

                // Validar fechas al cargar la página si hay valores
                if (dateFromInput.value || dateToInput.value) {
                    validateDates();
                }
            });
        </script>
    @endsection
