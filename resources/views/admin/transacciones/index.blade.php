{{-- resources/views/admin/transacciones/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Transacciones - EtnoVox Admin')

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

        {{-- Header con estadísticas --}}
        <div class="transactions-header">
            <div class="transactions-header-left">
                <h1 class="transactions-title">Transacciones</h1>
                <span class="transactions-total">{{ $transactions->total() }} registros</span>
            </div>
            <div class="transactions-header-right">
                <a href="{{ route('admin.transacciones.export', request()->query()) }}" class="btn-export-pdf"
                    target="_blank">
                    <i class="bi bi-filetype-pdf"></i> Exportar PDF
                </a>
            </div>
            <div class="transactions-stats">
                <span class="stat-item">
                    <span class="stat-label">Total General:</span>
                    <span class="stat-value">${{ number_format($totalGeneralFiltrado, 2) }}</span>
                </span>
                <span class="stat-item">
                    <span class="stat-label">Total en página:</span>
                    <span class="stat-value">${{ number_format($totalPagina, 2) }}</span>
                </span>
            </div>
        </div>

        {{-- Filtros en tiempo real --}}
        <div class="filters-container" id="filtersContainer">
            <div class="filters-grid">
                {{-- Buscador por usuario --}}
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
                            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Aprobadas
                            </option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pendientes
                            </option>
                            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rechazadas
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
                                @case('approved')
                                    Aprobadas
                                @break

                                @case('pending')
                                    Pendientes
                                @break

                                @case('rejected')
                                    Rechazadas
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

        {{-- Tabla de transacciones --}}
        <div class="table-container">
            <div class="table-wrapper">
                <table class="transactions-table">
                    <thead>
                        <tr>
                            <th class="col-id">ID</th>
                            <th class="col-user">Usuario</th>
                            <th class="col-plan">Plan</th>
                            <th class="col-amount">Monto</th>
                            <th class="col-status">Estado</th>
                            <th class="col-date">Fecha</th>
                            <th class="col-actions">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $transaction)
                            <tr>
                                <td class="col-id">
                                    <span class="transaction-id">#{{ $transaction->id }}</span>
                                </td>
                                <td class="col-user">
                                    <div class="user-cell">
                                        <div class="user-avatar">
                                            @if ($transaction->user->avatar)
                                                <img src="{{ $transaction->user->avatar }}" alt="Foto de perfil"
                                                    class="user-avatar">
                                            @else
                                                <span
                                                    class="profile-initials">{{ Str::limit($transaction->user->name, 2, '') }}</span>
                                            @endif
                                        </div>
                                        <div>
                                            <span class="user-name">{{ $transaction->user->name }}
                                                {{-- ✅ MOSTRAR BADGE SI EL USUARIO ESTÁ ELIMINADO --}}
                                                @if ($transaction->user->trashed())
                                                    <span class="badge-deleted"
                                                        style="background: rgba(248, 113, 113, 0.15); color: #f87171; font-size: 10px; padding: 2px 8px; border-radius: 12px; border: 1px solid rgba(248, 113, 113, 0.2); margin-left: 6px; font-weight: 600;">
                                                        Eliminado
                                                    </span>
                                                @endif
                                            </span>
                                            <span class="user-email">{{ $transaction->user->email }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="col-plan">
                                    @php
                                        $plan = null;
                                        if ($transaction->subscription) {
                                            $plan = $transaction->subscription->plan;
                                        }
                                    @endphp

                                    @if ($plan)
                                        <span class="badge-role">
                                            {{ $plan->name }}
                                            @if ($plan->trashed())
                                                <span class="badge-deleted"
                                                    style="background: rgba(248, 113, 113, 0.15); color: #f87171; font-size: 9px; padding: 2px 8px; border-radius: 12px; border: 1px solid rgba(248, 113, 113, 0.2); margin-left: 4px; font-weight: 600;">
                                                    Eliminado
                                                </span>
                                            @endif
                                        </span>
                                    @else
                                        <span class="badge-role" style="color: #f87171;">
                                            <i class="bi bi-exclamation-triangle"></i> N/A
                                        </span>
                                    @endif
                                </td>
                                <td class="col-amount">
                                    <span class="amount">${{ number_format($transaction->amount, 2) }}</span>
                                </td>
                                <td class="col-status">
                                    <span
                                        class="status-badge {{ $transaction->status === 'approved'
                                            ? 'status-approved'
                                            : ($transaction->status === 'pending'
                                                ? 'status-pending'
                                                : 'status-rejected') }}">
                                        <i
                                            class="bi {{ $transaction->status === 'approved'
                                                ? 'bi-check-circle-fill'
                                                : ($transaction->status === 'pending'
                                                    ? 'bi-clock'
                                                    : 'bi-x-circle-fill') }}"></i>
                                        @switch($transaction->status)
                                            @case('approved')
                                                Aprobada
                                            @break

                                            @case('pending')
                                                Pendiente
                                            @break

                                            @case('rejected')
                                                Rechazada
                                            @break

                                            @default
                                                {{ ucfirst($transaction->status) }}
                                        @endswitch
                                    </span>
                                </td>
                                <td class="col-date">
                                    <span class="date">{{ $transaction->created_at->format('d/m/Y H:i') }}</span>
                                </td>
                                <td class="col-actions">
                                    @if ($transaction->user)
                                        <a href="{{ route('admin.usuarios.show', $transaction->user->id) }}"
                                            class="btn-view-user" title="Ver usuario">
                                            <i class="bi bi-person"></i>
                                        </a>
                                    @else
                                        <span class="btn-view-user disabled" style="opacity: 0.3; cursor: not-allowed;">
                                            <i class="bi bi-person"></i>
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="empty-state">
                                        <i class="bi bi-receipt"></i>
                                        <p>No hay transacciones registradas</p>
                                        <span class="empty-hint">Las transacciones aparecerán aquí cuando los usuarios realicen
                                            pagos</span>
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
                            <strong>{{ $transactions->firstItem() ?? 0 }}</strong> -
                            <strong>{{ $transactions->lastItem() ?? 0 }}</strong>
                            de <strong>{{ $transactions->total() }}</strong> transacciones
                        </span>
                    </div>
                    <div class="pagination-controls">
                        {{ $transactions->onEachSide(1)->links('vendor.pagination.custom') }}
                    </div>
                </div>
            </div>
        </div>

        <style>
            /* ============================================
            ESTILOS - TRANSACCIONES
            ============================================ */

            .transactions-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                flex-wrap: wrap;
                gap: 16px;
                margin-bottom: 28px;
            }

            .transactions-header-left {
                display: flex;
                align-items: center;
                gap: 16px;
            }

            .transactions-title {
                font-size: 26px;
                font-weight: 800;
                font-family: 'Montserrat', sans-serif;
                color: var(--text-main);
                margin: 0;
            }

            .transactions-total {
                color: var(--text-muted);
                font-size: 14px;
                background: var(--bg-card);
                padding: 4px 14px;
                border-radius: 20px;
                border: 1px solid var(--border-color);
            }

            .transactions-stats {
                display: flex;
                gap: 24px;
                background: var(--bg-card);
                border: 1px solid var(--border-color);
                border-radius: 8px;
                padding: 8px 20px;
            }

            .stat-item {
                display: flex;
                align-items: center;
                gap: 6px;
                font-size: 14px;
            }

            .stat-label {
                color: var(--text-muted);
                font-weight: 500;
            }

            .stat-value {
                color: #34d399;
                font-weight: 700;
                font-size: 16px;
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

            /* ============================================
            TABLA DE TRANSACCIONES
            ============================================ */

            .transactions-table {
                width: 100%;
                border-collapse: collapse;
                min-width: 700px;
            }

            .transactions-table thead {
                background: var(--bg-base);
                border-bottom: 1px solid var(--border-color);
            }

            .transactions-table th {
                padding: 12px 14px;
                text-align: left;
                font-size: 11px;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                color: var(--text-muted);
                white-space: nowrap;
            }

            .transactions-table td {
                padding: 12px 14px;
                border-bottom: 1px solid rgba(255, 255, 255, 0.04);
                font-size: 13px;
                vertical-align: middle;
            }

            .transactions-table tbody tr:hover {
                background: rgba(255, 255, 255, 0.02);
            }

            /* Columnas */
            .col-id {
                min-width: 60px;
                width: 6%;
            }

            .col-user {
                min-width: 200px;
                width: 25%;
            }

            .col-plan {
                min-width: 100px;
                width: 14%;
            }

            .col-amount {
                min-width: 100px;
                width: 12%;
                text-align: left;
            }

            .col-status {
                min-width: 110px;
                width: 14%;
            }

            .col-date {
                min-width: 130px;
                width: 16%;
            }

            .col-actions {
                min-width: 60px;
                width: 8%;
                text-align: center;
            }

            /* Celdas */
            .transaction-id {
                font-weight: 600;
                color: var(--text-muted);
                font-size: 12px;
            }

            .user-cell {
                display: flex;
                align-items: center;
                gap: 10px;
            }

            .user-avatar {
                width: 34px;
                height: 34px;
                border-radius: 50%;
                background: var(--primary);
                color: var(--bg-base);
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: 700;
                font-size: 13px;
                flex-shrink: 0;
                text-transform: uppercase;
                overflow: hidden;
            }

            .user-avatar img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .user-name {
                font-weight: 600;
                color: var(--text-main);
                display: block;
            }

            .user-email {
                font-size: 12px;
                color: var(--text-muted);
                display: block;
            }

            .amount {
                font-weight: 700;
                color: var(--text-main);
                font-size: 14px;
            }

            .date {
                font-size: 13px;
                color: var(--text-muted);
            }

            /* Estados */
            .status-badge {
                display: inline-flex;
                align-items: center;
                gap: 4px;
                padding: 4px 12px;
                border-radius: 20px;
                font-size: 12px;
                font-weight: 600;
                white-space: nowrap;
            }

            .status-approved {
                background: rgba(52, 211, 153, 0.15);
                color: #34d399;
                border: 1px solid rgba(52, 211, 153, 0.2);
            }

            .status-pending {
                background: rgba(96, 165, 250, 0.15);
                color: #60a5fa;
                border: 1px solid rgba(96, 165, 250, 0.2);
            }

            .status-rejected {
                background: rgba(248, 113, 113, 0.15);
                color: #f87171;
                border: 1px solid rgba(248, 113, 113, 0.2);
            }

            /* Botón Ver Usuario */
            .btn-view-user {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 32px;
                height: 32px;
                border-radius: 50%;
                background: transparent;
                border: 1px solid var(--border-color);
                color: var(--text-muted);
                text-decoration: none;
                transition: all 0.2s ease;
                cursor: pointer;
            }

            .btn-view-user:hover {
                border-color: var(--text-main);
                color: var(--text-main);
                background: rgba(255, 255, 255, 0.03);
                transform: translateY(-1px);
            }

            .btn-view-user i {
                font-size: 16px;
            }

            /* Empty state */
            .empty-state {
                text-align: center;
                padding: 60px 20px !important;
                color: var(--text-muted);
            }

            .empty-state i {
                font-size: 48px;
                display: block;
                margin-bottom: 16px;
                opacity: 0.3;
            }

            .empty-state p {
                font-size: 18px;
                font-weight: 600;
                color: var(--text-main);
                margin-bottom: 4px;
            }

            .empty-state .empty-hint {
                font-size: 14px;
                opacity: 0.7;
            }

            /* ============================================
            RESPONSIVE
            ============================================ */

            @media (max-width: 1024px) {
                .transactions-table {
                    min-width: 650px;
                }

                .transactions-stats {
                    flex-direction: column;
                    gap: 4px;
                    padding: 12px 16px;
                }
            }

            @media (max-width: 768px) {
                .transactions-header {
                    flex-direction: column;
                    align-items: stretch;
                }

                .transactions-header-left {
                    flex-wrap: wrap;
                }

                .transactions-stats {
                    flex-direction: row;
                    flex-wrap: wrap;
                    justify-content: center;
                }

                .filters-grid {
                    grid-template-columns: 1fr !important;
                }
            }

            @media (max-width: 480px) {
                .transactions-title {
                    font-size: 20px;
                }

                .transactions-stats {
                    flex-direction: column;
                    align-items: center;
                }

                .stat-item {
                    font-size: 13px;
                }

                .user-avatar {
                    width: 28px;
                    height: 28px;
                    font-size: 11px;
                }

                .user-name {
                    font-size: 13px;
                }

                .user-email {
                    font-size: 11px;
                }

                .status-badge {
                    font-size: 11px;
                    padding: 2px 10px;
                }

                .col-actions {
                    min-width: 50px;
                }

                .btn-view-user {
                    width: 28px;
                    height: 28px;
                }

                .btn-view-user i {
                    font-size: 14px;
                }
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

                // Función para actualizar el min de fecha fin
                function updateDateToMin() {
                    if (dateFromInput.value) {
                        dateToInput.setAttribute('min', dateFromInput.value);
                    } else {
                        dateToInput.removeAttribute('min');
                    }
                }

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

                // Actualizar min de fecha fin cuando cambia fecha inicio
                dateFromInput.addEventListener('change', function() {
                    updateDateToMin();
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

                // Buscador con debounce
                searchInput.addEventListener('input', function() {
                    clearSearchBtn.style.display = this.value ? 'flex' : 'none';
                    clearTimeout(filterTimeout);
                    filterTimeout = setTimeout(applyFilters, 400);
                });

                // Selects - aplicar al cambiar
                statusSelect.addEventListener('change', applyFilters);
                planSelect.addEventListener('change', applyFilters);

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
                    dateToInput.removeAttribute('min');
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
                            updateDateToMin();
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
                    updateDateToMin();
                    validateDates();
                }
            });
        </script>
    @endsection