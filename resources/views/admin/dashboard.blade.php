{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.admin')

@section('title', 'Dashboard - EtnoVox Admin')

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

        {{-- HEADER --}}
        <div class="dashboard-header">
            <div class="dashboard-header-left">
                <h1 class="dashboard-title">Panel de Administración</h1>
                <span class="dashboard-subtitle">Bienvenido, {{ Auth::user()->name }}</span>
            </div>
            <div class="dashboard-header-right">
                <span class="dashboard-date">{{ now()->format('d/m/Y H:i') }}</span>
            </div>
        </div>

        {{-- FILTROS --}}
        <div class="filters-container" id="filtersContainer">
            <div class="filters-grid">
                {{-- Filtro de fecha desde --}}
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

                {{-- Filtro de fecha hasta --}}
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

                {{-- Botón limpiar filtros --}}
                <button type="button" id="clearFilters" class="btn-clear-filters">
                    <i class="bi bi-arrow-counterclockwise"></i>
                    <span>Limpiar filtros</span>
                </button>
            </div>

            {{-- Mensaje de error de fechas --}}
            <div id="dateError" style="display: none; margin-top: 12px; padding: 10px 16px; background: rgba(248, 113, 113, 0.12); border: 1px solid rgba(248, 113, 113, 0.25); border-radius: 8px; color: #f87171; font-size: 13px; font-weight: 500;">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span id="dateErrorMessage">La fecha de inicio no puede ser mayor que la fecha de fin.</span>
            </div>

            {{-- Filtros activos --}}
            <div class="active-filters" id="activeFilters">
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

        {{-- ============================================
    ESTADÍSTICAS PRINCIPALES
    ============================================ --}}
        <div class="admin-stats-grid">
            {{-- Usuarios --}}
            <div class="admin-stat-card admin-stat-highlight">
                <div class="stat-header">
                    <i class="bi bi-people"></i>
                    <span class="stat-label">Usuarios Totales</span>
                </div>
                <strong>{{ number_format($totalUsers) }}</strong>
                <small class="stat-change positive">
                    <i class="bi bi-arrow-up"></i> +{{ number_format($newUsers) }} nuevos (30d)
                </small>
            </div>

            {{-- Suscripciones Activas --}}
            <div class="admin-stat-card admin-stat-highlight">
                <div class="stat-header">
                    <i class="bi bi-star-fill"></i>
                    <span class="stat-label">Suscripciones Activas</span>
                </div>
                <strong>{{ number_format($totalSubscriptions) }}</strong>
                <small class="stat-change neutral">
                    <i class="bi bi-dot"></i> {{ number_format($proUsers) }} usuarios Pro
                </small>
            </div>

            {{-- Ingresos Totales --}}
            <div class="admin-stat-card admin-stat-highlight">
                <div class="stat-header">
                    <i class="bi bi-currency-dollar"></i>
                    <span class="stat-label">Ingresos Totales</span>
                </div>
                <strong>${{ number_format($totalRevenue, 2) }}</strong>
                <small class="stat-change {{ $revenueChange >= 0 ? 'positive' : 'negative' }}">
                    <i class="bi bi-{{ $revenueChange >= 0 ? 'arrow-up' : 'arrow-down' }}"></i>
                    {{ number_format(abs($revenueChange), 1) }}% vs mes pasado
                </small>
            </div>

            {{-- Ingresos del Mes --}}
            <div class="admin-stat-card admin-stat-highlight">
                <div class="stat-header">
                    <i class="bi bi-calendar-month"></i>
                    <span class="stat-label">Ingresos del Mes</span>
                </div>
                <strong>${{ number_format($monthlyRevenue, 2) }}</strong>
                <small class="stat-change neutral">
                    <i class="bi bi-calendar3"></i> {{ now()->format('F Y') }}
                </small>
            </div>

            {{-- Traducciones Voz --}}
            <div class="admin-stat-card admin-stat-highlight">
                <div class="stat-header">
                    <i class="bi bi-mic"></i>
                    <span class="stat-label">Traducciones Voz</span>
                </div>
                <strong>{{ number_format($totalVoiceTranslations) }}</strong>
                <small class="stat-change neutral">
                    <i class="bi bi-clock"></i> +{{ number_format($recentVoiceTranslations) }} (30d)
                </small>
            </div>

            {{-- Traducciones Texto --}}
            <div class="admin-stat-card admin-stat-highlight">
                <div class="stat-header">
                    <i class="bi bi-pencil"></i>
                    <span class="stat-label">Traducciones Texto</span>
                </div>
                <strong>{{ number_format($totalTextTranslations) }}</strong>
                <small class="stat-change neutral">
                    <i class="bi bi-clock"></i> +{{ number_format($recentTextTranslations) }} (30d)
                </small>
            </div>
        </div>

        {{-- ============================================
    GRÁFICO DE INGRESOS MENSUALES
    ============================================ --}}
        <div class="admin-card" style="margin-bottom: 24px;">
            <div class="card-header">
                <i class="bi bi-graph-up-arrow"></i>
                <h3>Ingresos Mensuales (últimos 6 meses)</h3>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <div class="chart-bars">
                        @php
                            $maxValue = $monthlyRevenueChart->max('total') ?: 1;
                        @endphp
                        @foreach ($monthlyRevenueChart as $item)
                            <div class="chart-bar-wrapper">
                                <div class="chart-bar" style="height: {{ ($item['total'] / $maxValue) * 100 }}%;">
                                    <span class="chart-bar-value">${{ number_format($item['total'], 0) }}</span>
                                </div>
                                <span class="chart-bar-label">{{ $item['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- ============================================
    FILA DE 2 COLUMNAS: Planes Populares + Acciones Rápidas
    ============================================ --}}
        <div class="dashboard-grid">
            {{-- Planes más populares --}}
            <div class="admin-card">
                <div class="card-header">
                    <i class="bi bi-trophy"></i>
                    <h3>Planes más populares</h3>
                </div>
                <div class="card-body">
                    @if ($topPlans->count() > 0)
                        @foreach ($topPlans as $plan)
                            <div class="popular-plan-item">
                                <div class="popular-plan-info">
                                    <span class="popular-plan-name">{{ $plan->name }}</span>
                                    <span class="popular-plan-price">${{ number_format($plan->price, 2) }}</span>
                                </div>
                                <div class="popular-plan-count">
                                    <span class="badge-status status-active">
                                        <i class="bi bi-people"></i> {{ $plan->subscriptions_count }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="empty-state-card">
                            <i class="bi bi-tags"></i>
                            <p>No hay planes con suscripciones activas</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Acciones Rápidas --}}
            <div class="admin-card">
                <div class="card-header">
                    <i class="bi bi-lightning-fill"></i>
                    <h3>Acciones Rápidas</h3>
                </div>
                <div class="card-body">
                    <div class="quick-actions-grid">
                        <a href="{{ route('admin.usuarios.index') }}" class="quick-action-btn">
                            <i class="bi bi-people"></i>
                            <span>Usuarios</span>
                        </a>
                        <a href="{{ route('admin.planes.index') }}" class="quick-action-btn">
                            <i class="bi bi-tags"></i>
                            <span>Planes</span>
                        </a>
                        <a href="{{ route('admin.suscripciones.index') }}" class="quick-action-btn">
                            <i class="bi bi-credit-card"></i>
                            <span>Suscripciones</span>
                        </a>
                        <a href="{{ route('admin.transacciones.index') }}" class="quick-action-btn">
                            <i class="bi bi-receipt"></i>
                            <span>Transacciones</span>
                        </a>
                        <a href="{{ route('admin.usuarios.create') }}" class="quick-action-btn">
                            <i class="bi bi-person-plus"></i>
                            <span>Nuevo Usuario</span>
                        </a>
                        <a href="{{ route('admin.planes.create') }}" class="quick-action-btn">
                            <i class="bi bi-plus-circle"></i>
                            <span>Nuevo Plan</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- ============================================
    USUARIOS RECIENTES
    ============================================ --}}
        <div class="admin-card" style="margin-top: 24px;">
            <div class="card-header">
                <i class="bi bi-clock-history"></i>
                <h3>Usuarios Recientes</h3>
                <a href="{{ route('admin.usuarios.index') }}" class="btn-link-sm">
                    Ver todos <i class="bi bi-chevron-right"></i>
                </a>
            </div>
            <div class="card-body">
                @if ($recentUsers->count() > 0)
                    <div class="recent-users-list">
                        @foreach ($recentUsers as $user)
                            <div class="recent-user-item">
                                <div class="recent-user-info">
                                    <div class="user-avatar">
                                        @if ($user->avatar)
                                            <img src="{{ $user->avatar }}" alt="Avatar">
                                        @else
                                            <span>{{ Str::limit($user->name, 2, '') }}</span>
                                        @endif
                                    </div>
                                    <div class="recent-user-details">
                                        <span class="recent-user-name">{{ $user->name }}</span>
                                        <span class="recent-user-email">{{ $user->email }}</span>
                                    </div>
                                </div>
                                <div class="recent-user-meta">
                                    <span class="recent-user-plan">
                                        @if ($user->isSuspended())
                                            <span class="badge-status badge-suspended">
                                                <i class="bi bi-slash-circle"></i> Suspendido
                                            </span>
                                        @elseif($user->hasActiveSubscription())
                                            @php $plan = $user->subscription->plan; @endphp
                                            @if ($plan)
                                                <span class="badge-status badge-active">
                                                    <i class="bi bi-star-fill"></i> {{ $plan->name }}
                                                    @if ($plan->trashed())
                                                        <span class="badge-deleted" style="background: rgba(248, 113, 113, 0.15); color: #f87171; font-size: 9px; padding: 2px 8px; border-radius: 12px; border: 1px solid rgba(248, 113, 113, 0.2); margin-left: 4px; font-weight: 600;">
                                                            Eliminado
                                                        </span>
                                                    @endif
                                                </span>
                                            @else
                                                <span class="badge-status badge-freemium" style="color: #f87171;">
                                                    <i class="bi bi-exclamation-triangle"></i> Plan no disponible
                                                </span>
                                            @endif
                                        @else
                                            <span class="badge-status badge-freemium">
                                                <i class="bi bi-box"></i> Freemium
                                            </span>
                                        @endif
                                    </span>
                                    <span class="recent-user-date">{{ $user->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state-card">
                        <i class="bi bi-people"></i>
                        <p>No hay usuarios recientes</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- ============================================
    TRANSACCIONES RECIENTES
    ============================================ --}}
        <div class="admin-card" style="margin-top: 24px;">
            <div class="card-header">
                <i class="bi bi-receipt"></i>
                <h3>Transacciones Recientes</h3>
                <a href="{{ route('admin.transacciones.index') }}" class="btn-link-sm">
                    Ver todos <i class="bi bi-chevron-right"></i>
                </a>
            </div>
            <div class="card-body">
                @if ($recentTransactions->count() > 0)
                    <div class="table-responsive">
                        <table class="transactions-table">
                            <thead>
                                <tr>
                                    <th>Usuario</th>
                                    <th>Plan</th>
                                    <th>Monto</th>
                                    <th>Estado</th>
                                    <th>Fecha</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentTransactions as $transaction)
                                    <tr>
                                        <td>
                                            <span class="user-name">{{ $transaction->user->name ?? 'N/A' }}</span>
                                        </td>
                                        <td>
                                            @php $plan = $transaction->subscription->plan ?? null; @endphp
                                            @if ($plan)
                                                <span class="plan-badge">
                                                    {{ $plan->name }}
                                                    @if ($plan->trashed())
                                                        <span class="badge-deleted" style="background: rgba(248, 113, 113, 0.15); color: #f87171; font-size: 9px; padding: 2px 8px; border-radius: 12px; border: 1px solid rgba(248, 113, 113, 0.2); margin-left: 4px; font-weight: 600;">
                                                            Eliminado
                                                        </span>
                                                    @endif
                                                </span>
                                            @else
                                                <span class="plan-badge" style="color: #f87171;">
                                                    <i class="bi bi-exclamation-triangle"></i> Plan no disponible
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <strong>${{ number_format($transaction->amount, 2) }}</strong>
                                        </td>
                                        <td>
                                            <span
                                                class="status-badge {{ $transaction->status === 'approved' ? 'status-active' : ($transaction->status === 'pending' ? 'status-pending' : 'status-cancelled') }}">
                                                <i
                                                    class="bi {{ $transaction->status === 'approved' ? 'bi-check-circle-fill' : ($transaction->status === 'pending' ? 'bi-clock' : 'bi-x-circle-fill') }}"></i>
                                                {{ ucfirst($transaction->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span
                                                class="date">{{ $transaction->created_at->format('d/m/Y H:i') }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty-state-card">
                        <i class="bi bi-receipt"></i>
                        <p>No hay transacciones recientes</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ============================================
ESTILOS ADICIONALES
============================================ --}}
    <style>
        /* ============================================
        DASHBOARD HEADER
        ============================================ */
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 28px;
        }

        .dashboard-header-left {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .dashboard-title {
            font-size: 28px;
            font-weight: 800;
            font-family: 'Montserrat', sans-serif;
            color: var(--text-main);
            margin: 0;
        }

        .dashboard-subtitle {
            color: var(--text-muted);
            font-size: 15px;
            font-weight: 500;
        }

        .dashboard-header-right {
            color: var(--text-muted);
            font-size: 14px;
            background: var(--bg-card);
            padding: 8px 16px;
            border-radius: 8px;
            border: 1px solid var(--border-color);
        }

        /* ============================================
        ESTADÍSTICAS - STATS
        ============================================ */
        .admin-stat-card {
            position: relative;
        }

        .stat-header {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 6px;
        }

        .stat-header i {
            font-size: 18px;
            color: var(--text-muted);
            opacity: 0.7;
        }

        .stat-header .stat-label {
            color: var(--text-muted);
            font-size: 13px;
            font-weight: 500;
            margin: 0;
        }

        .admin-stat-card strong {
            font-size: 32px;
            display: block;
            margin-bottom: 4px;
        }

        .stat-change {
            font-size: 12px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .stat-change.positive {
            color: #34d399;
        }

        .stat-change.negative {
            color: #f87171;
        }

        .stat-change.neutral {
            color: var(--text-muted);
        }

        .stat-change i {
            font-size: 12px;
        }

        /* ============================================
        GRÁFICO DE BARRAS
        ============================================ */
        .chart-container {
            padding: 16px 0 8px 0;
            overflow-x: auto;
        }

        .chart-bars {
            display: flex;
            align-items: flex-end;
            justify-content: space-around;
            gap: 16px;
            min-height: 160px;
            padding-bottom: 32px;
        }

        .chart-bar-wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            flex: 1;
            height: 100%;
        }

        .chart-bar {
            width: 100%;
            max-width: 60px;
            min-height: 8px;
            background: linear-gradient(180deg, var(--primary), var(--border-color));
            border-radius: 4px 4px 0 0;
            position: relative;
            transition: height 0.6s ease;
            cursor: pointer;
            min-width: 30px;
        }

        .chart-bar:hover {
            opacity: 0.8;
            transform: scaleY(1.02);
        }

        .chart-bar-value {
            position: absolute;
            top: -22px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 10px;
            font-weight: 600;
            color: var(--text-main);
            white-space: nowrap;
            opacity: 0.8;
        }

        .chart-bar-label {
            margin-top: 8px;
            font-size: 11px;
            color: var(--text-muted);
            font-weight: 500;
            text-align: center;
        }

        /* ============================================
        DASHBOARD GRID
        ============================================ */
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            margin-bottom: 24px;
        }

        /* ============================================
        PLANES POPULARES
        ============================================ */
        .popular-plan-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.04);
        }

        .popular-plan-item:last-child {
            border-bottom: none;
        }

        .popular-plan-info {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .popular-plan-name {
            font-weight: 600;
            color: var(--text-main);
        }

        .popular-plan-price {
            font-size: 13px;
            color: var(--text-muted);
        }

        .popular-plan-count .badge-status {
            font-size: 12px;
        }

        /* ============================================
        ACCIONES RÁPIDAS
        ============================================ */
        .quick-actions-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }

        .quick-action-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 16px 12px;
            background: var(--bg-base);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            color: var(--text-main);
            text-decoration: none;
            transition: all 0.2s ease;
            font-weight: 500;
            font-size: 13px;
        }

        .quick-action-btn:hover {
            border-color: var(--text-main);
            background: rgba(255, 255, 255, 0.03);
            transform: translateY(-2px);
        }

        .quick-action-btn i {
            font-size: 24px;
            color: var(--primary);
        }

        .quick-action-btn:hover i {
            color: var(--text-main);
        }

        /* ============================================
        USUARIOS RECIENTES
        ============================================ */
        .recent-users-list {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .recent-user-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 12px;
            border-radius: 8px;
            transition: background 0.2s ease;
        }

        .recent-user-item:hover {
            background: rgba(255, 255, 255, 0.03);
        }

        .recent-user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .recent-user-info .user-avatar {
            width: 36px;
            height: 36px;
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

        .recent-user-info .user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .recent-user-details {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .recent-user-name {
            font-weight: 600;
            color: var(--text-main);
        }

        .recent-user-email {
            font-size: 12px;
            color: var(--text-muted);
        }

        .recent-user-meta {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .recent-user-plan .badge-status {
            font-size: 11px;
            padding: 2px 10px;
        }

        .recent-user-date {
            font-size: 12px;
            color: var(--text-muted);
        }

        /* ============================================
        TRANSACCIONES (tabla reutilizada)
        ============================================ */
        .transactions-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .transactions-table thead {
            background: var(--bg-base);
            border-bottom: 1px solid var(--border-color);
        }

        .transactions-table th {
            padding: 10px 12px;
            text-align: left;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted);
        }

        .transactions-table td {
            padding: 10px 12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.04);
            vertical-align: middle;
        }

        .transactions-table tbody tr:hover {
            background: rgba(255, 255, 255, 0.02);
        }

        .transactions-table .user-name {
            font-weight: 500;
            color: var(--text-main);
        }

        .transactions-table .plan-badge {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
            background: rgba(255, 255, 255, 0.06);
            color: var(--text-muted);
            border: 1px solid var(--border-color);
        }

        .transactions-table .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .transactions-table .status-active {
            background: rgba(52, 211, 153, 0.15);
            color: #34d399;
            border: 1px solid rgba(52, 211, 153, 0.2);
        }

        .transactions-table .status-pending {
            background: rgba(96, 165, 250, 0.15);
            color: #60a5fa;
            border: 1px solid rgba(96, 165, 250, 0.2);
        }

        .transactions-table .status-cancelled {
            background: rgba(248, 113, 113, 0.15);
            color: #f87171;
            border: 1px solid rgba(248, 113, 113, 0.2);
        }

        .transactions-table .date {
            font-size: 12px;
            color: var(--text-muted);
        }

        /* ============================================
        RESPONSIVE
        ============================================ */
        @media (max-width: 1024px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }

            .quick-actions-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 768px) {
            .dashboard-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .dashboard-header-right {
                align-self: stretch;
                text-align: center;
            }

            .admin-stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .admin-stat-card strong {
                font-size: 24px;
            }

            .chart-bars {
                gap: 8px;
            }

            .chart-bar {
                min-width: 24px;
            }

            .quick-actions-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .recent-user-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }

            .recent-user-meta {
                width: 100%;
                justify-content: space-between;
            }

            .transactions-table {
                font-size: 12px;
            }

            .transactions-table th,
            .transactions-table td {
                padding: 8px 10px;
            }
        }

        @media (max-width: 480px) {
            .admin-stats-grid {
                grid-template-columns: 1fr;
            }

            .dashboard-title {
                font-size: 22px;
            }

            .chart-bars {
                gap: 4px;
            }

            .chart-bar {
                min-width: 20px;
            }

            .quick-actions-grid {
                grid-template-columns: 1fr 1fr;
                gap: 8px;
            }

            .quick-action-btn {
                padding: 12px 8px;
                font-size: 12px;
            }

            .quick-action-btn i {
                font-size: 20px;
            }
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

    {{-- ============================================
SCRIPTS - FILTROS EN TIEMPO REAL
============================================ --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // ============================================
            // 1. FILTROS EN TIEMPO REAL
            // ============================================

            const dateFromInput = document.getElementById('filterDateFrom');
            const dateToInput = document.getElementById('filterDateTo');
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
                const date_from = dateFromInput.value;
                const date_to = dateToInput.value;

                // Limpiar y establecer parámetros
                params.delete('date_from');
                params.delete('date_to');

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

            // Limpiar todos los filtros
            clearFiltersBtn.addEventListener('click', function() {
                dateFromInput.value = '';
                dateToInput.value = '';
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

                    if (filter === 'date_from') {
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
            // 5. VALIDACIÓN INICIAL
            // ============================================

            // Validar fechas al cargar la página si hay valores
            if (dateFromInput.value || dateToInput.value) {
                updateDateToMin();
                validateDates();
            }
        });
    </script>
@endsection