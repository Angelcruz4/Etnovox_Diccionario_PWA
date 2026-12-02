<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Suscripciones</title>
    <style>
        /* ============================================
        ESTILOS PARA PDF (EXACTAMENTE IGUAL A TRANSACCIONES)
        ============================================ */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 11px;
            color: #1a1a1a;
            background: #ffffff;
            padding: 20px;
        }

        /* ============================================
        HEADER DEL REPORTE
        ============================================ */
        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 3px solid #333333;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .report-header-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .report-logo {
            max-height: 50px;
            width: auto;
        }

        .report-title h1 {
            font-size: 20px;
            font-weight: 800;
            color: #1a1a1a;
            font-family: 'Helvetica', 'Arial', sans-serif;
            margin: 0;
        }

        .report-title .subtitle {
            font-size: 12px;
            color: #666666;
            margin-top: 2px;
        }

        .report-header-right {
            text-align: right;
            font-size: 10px;
            color: #666666;
            line-height: 1.6;
        }

        .report-header-right strong {
            color: #1a1a1a;
        }

        /* ============================================
        FILTROS APLICADOS
        ============================================ */
        .filters-section {
            background: #f5f5f5;
            border: 1px solid #e0e0e0;
            border-radius: 4px;
            padding: 10px 14px;
            margin-bottom: 20px;
        }

        .filters-section .filters-title {
            font-size: 11px;
            font-weight: 700;
            color: #333333;
            margin-bottom: 6px;
        }

        .filters-section .filters-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        .filters-section .filter-item {
            font-size: 10px;
            color: #555555;
        }

        .filters-section .filter-item strong {
            color: #1a1a1a;
        }

        .filters-section .no-filters {
            font-size: 10px;
            color: #888888;
            font-style: italic;
        }

        /* ============================================
        RESUMEN DE ESTADÍSTICAS
        ============================================ */
        .stats-summary {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .stat-box {
            background: #f8f8f8;
            border: 1px solid #e0e0e0;
            border-radius: 4px;
            padding: 8px 16px;
            min-width: 120px;
        }

        .stat-box .stat-label {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #888888;
        }

        .stat-box .stat-value {
            font-size: 16px;
            font-weight: 700;
            color: #1a1a1a;
        }

        .stat-box .stat-value.green {
            color: #22a65e;
        }

        .stat-box .stat-value.orange {
            color: #e68a2e;
        }

        .stat-box .stat-value.red {
            color: #d93030;
        }

        .stat-box .stat-value.purple {
            color: #8b5cf6;
        }

        /* ============================================
        TABLA DE SUSCRIPCIONES
        ============================================ */
        .table-container {
            width: 100%;
            overflow-x: auto;
        }

        .subscriptions-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
        }

        .subscriptions-table thead {
            background: #333333;
            color: #ffffff;
        }

        .subscriptions-table thead th {
            padding: 8px 10px;
            text-align: left;
            font-weight: 600;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }

        .subscriptions-table tbody tr {
            border-bottom: 1px solid #e8e8e8;
        }

        .subscriptions-table tbody tr:hover {
            background: #f8f8f8;
        }

        .subscriptions-table tbody td {
            padding: 7px 10px;
            vertical-align: middle;
            word-break: break-word;
            max-width: 150px;
        }

        /* Columnas específicas */
        .col-user {
            width: 22%;
        }

        .col-user .user-name {
            font-weight: 600;
            color: #1a1a1a;
            display: block;
        }

        .col-user .user-email {
            font-size: 9px;
            color: #888888;
            display: block;
            word-break: break-all;
        }

        .col-plan {
            width: 14%;
        }

        .col-plan .plan-badge {
            display: inline-block;
            padding: 2px 10px;
            background: #f0f0f0;
            border-radius: 3px;
            font-size: 9px;
            font-weight: 600;
            color: #555555;
        }

        .col-status {
            width: 14%;
        }

        .col-status .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 12px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-active {
            background: #e6f7ed;
            color: #22a65e;
        }

        .status-pending {
            background: #fff3e6;
            color: #e68a2e;
        }

        .status-cancelled {
            background: #fde6e6;
            color: #d93030;
        }

        .status-past_due {
            background: #fef3c7;
            color: #d97706;
        }

        .col-dates {
            width: 28%;
        }

        .col-dates .date-item {
            font-size: 9px;
            color: #666666;
            display: block;
            line-height: 1.6;
        }

        .col-dates .date-item .date-label {
            font-weight: 600;
            color: #1a1a1a;
        }

        .col-dates .date-cancelled {
            color: #d93030;
        }

        .col-dates .date-cancelled .date-label {
            color: #d93030;
        }

        .col-amount {
            width: 12%;
            text-align: left;
            font-weight: 700;
            font-size: 11px;
        }

        /* ============================================
        FOOTER DEL REPORTE
        ============================================ */
        .report-footer {
            margin-top: 25px;
            padding-top: 15px;
            border-top: 2px solid #333333;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 9px;
            color: #888888;
        }

        .report-footer .footer-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .report-footer .footer-right {
            text-align: right;
        }

        .page-break {
            page-break-after: always;
        }

        /* ============================================
        RESPONSIVE PARA TEXTOS LARGOS
        ============================================ */
        @media print {
            body {
                padding: 10px;
            }

            .subscriptions-table tbody td {
                word-break: break-word;
                overflow-wrap: break-word;
            }

            .col-user .user-email {
                font-size: 8px;
            }
        }

        @media screen and (max-width: 768px) {
            .subscriptions-table {
                font-size: 9px;
            }

            .subscriptions-table thead th,
            .subscriptions-table tbody td {
                padding: 5px 6px;
            }

            .stat-box {
                min-width: 80px;
                padding: 6px 12px;
            }

            .stat-box .stat-value {
                font-size: 14px;
            }

            .report-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .report-header-right {
                text-align: left;
                width: 100%;
            }

            .filters-section .filters-grid {
                flex-direction: column;
                gap: 4px;
            }

            .stats-summary {
                gap: 10px;
            }

            .col-dates {
                width: 25%;
            }
        }

        .col-user .user-email {
            word-break: break-all;
            max-width: 150px;
        }
    </style>
</head>

<body>

    {{-- HEADER --}}
    <div class="report-header">
        <div class="report-header-left">

            @php
                // ✅ Convertir imagen a base64 para PDF (EXACTAMENTE IGUAL)
                $logoPath = public_path('img/Logotipo_EtnoVox.png');
                $logoBase64 = '';

                if (file_exists($logoPath)) {
                    $imageData = file_get_contents($logoPath);
                    $imageType = pathinfo($logoPath, PATHINFO_EXTENSION);
                    $logoBase64 = 'data:image/' . $imageType . ';base64,' . base64_encode($imageData);
                }
            @endphp

            @if ($logoBase64)
                <img src="{{ $logoBase64 }}" alt="EtnoVox" class="report-logo" style="max-height: 100px; width: auto;">
            @else
                <div style="font-size: 24px; font-weight: 900; color: #1a1a1a;">EtnoVox</div>
            @endif

            <div class="report-title">
                <h1>Reporte de Suscripciones</h1>
                <div class="subtitle">Reporte generado el {{ $fechaGeneracion }}</div>
            </div>
        </div>
        <div class="report-header-right">
            <strong>EtnoVox</strong><br>
            {{ $fechaGeneracion }}<br>
            Total: {{ $totalSuscripciones }} suscripciones
        </div>
    </div>

    {{-- FILTROS APLICADOS --}}
    <div class="filters-section">
        <div class="filters-title">📋 Filtros aplicados</div>
        <div class="filters-grid">
            @php
                $filtrosActivos = false;
            @endphp

            @if ($filtros['search'])
                @php $filtrosActivos = true; @endphp
                <span class="filter-item"><strong>Búsqueda:</strong> {{ $filtros['search'] }}</span>
            @endif

            @if ($filtros['status'])
                @php $filtrosActivos = true; @endphp
                <span class="filter-item"><strong>Estado:</strong>
                    @switch($filtros['status'])
                        @case('active')
                            Activas
                        @break

                        @case('pending')
                            Pendientes
                        @break

                        @case('cancelled')
                            Canceladas
                        @break

                        @case('past_due')
                            Vencidas
                        @break

                        @default
                            {{ $filtros['status'] }}
                    @endswitch
                </span>
            @endif

            @if ($planNombre)
                @php $filtrosActivos = true; @endphp
                <span class="filter-item"><strong>Plan:</strong> {{ $planNombre }}</span>
            @endif

            @if ($filtros['date_from'])
                @php $filtrosActivos = true; @endphp
                <span class="filter-item"><strong>Desde:</strong>
                    {{ \Carbon\Carbon::parse($filtros['date_from'])->format('d/m/Y') }}</span>
            @endif

            @if ($filtros['date_to'])
                @php $filtrosActivos = true; @endphp
                <span class="filter-item"><strong>Hasta:</strong>
                    {{ \Carbon\Carbon::parse($filtros['date_to'])->format('d/m/Y') }}</span>
            @endif

            @if (!$filtrosActivos)
                <span class="no-filters">No se aplicaron filtros - Mostrando todas las suscripciones</span>
            @endif
        </div>
    </div>

    {{-- ESTADÍSTICAS --}}
    <div class="stats-summary">
        <div class="stat-box">
            <div class="stat-label">Total Suscripciones</div>
            <div class="stat-value">{{ $totalSuscripciones }}</div>
        </div>
        <div class="stat-box">
            <div class="stat-label">Activas</div>
            <div class="stat-value green">{{ $totalActivas }}</div>
        </div>
        <div class="stat-box">
            <div class="stat-label">Pendientes</div>
            <div class="stat-value orange">{{ $totalPendientes }}</div>
        </div>
        <div class="stat-box">
            <div class="stat-label">Canceladas</div>
            <div class="stat-value red">{{ $totalCanceladas }}</div>
        </div>
        <div class="stat-box">
            <div class="stat-label">Vencidas</div>
            <div class="stat-value purple">{{ $totalVencidas }}</div>
        </div>
    </div>

    {{-- TABLA DE SUSCRIPCIONES --}}
    <div class="table-container">
        <table class="subscriptions-table">
            <thead>
                <tr>
                    <th class="col-user">Usuario</th>
                    <th class="col-plan">Plan</th>
                    <th class="col-status">Estado</th>
                    <th class="col-dates">Fechas</th>
                    <th class="col-amount">Pagó</th>
                </tr>
            </thead>
            <tbody>
                @forelse($subscriptions as $sub)
                    @php
                        $transaction = $sub->transactions()->where('status', 'approved')->first();
                        $paidPrice = $transaction ? $transaction->amount : $sub->plan->price;
                    @endphp
                    <tr>
                        <td class="col-user">
                            <span class="user-name">{{ $sub->user->name ?? 'N/A' }}</span>
                            <span class="user-email">{{ $sub->user->email ?? 'N/A' }}</span>
                        </td>
                        <td class="col-plan">
                            <span class="plan-badge">{{ $sub->plan->name ?? 'N/A' }}</span>
                        </td>
                        <td class="col-status">
                            <span
                                class="status-badge 
                                {{ $sub->status === 'active'
                                    ? 'status-active'
                                    : ($sub->status === 'pending'
                                        ? 'status-pending'
                                        : ($sub->status === 'past_due'
                                            ? 'status-past_due'
                                            : 'status-cancelled')) }}">
                                @switch($sub->status)
                                    @case('active')
                                        Activa
                                    @break

                                    @case('pending')
                                        Pendiente
                                    @break

                                    @case('cancelled')
                                        Cancelada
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
                            <span class="date-item">
                                <span class="date-label">Inicio:</span>
                                {{ $sub->starts_at ? $sub->starts_at->format('d/m/Y') : '-' }}
                            </span>
                            <span class="date-item">
                                <span class="date-label">Vence:</span>
                                {{ $sub->expires_at ? $sub->expires_at->format('d/m/Y') : '-' }}
                            </span>
                            @if ($sub->canceled_at)
                                <span class="date-item date-cancelled">
                                    <span class="date-label">Canceló:</span>
                                    {{ $sub->canceled_at->format('d/m/Y') }}
                                </span>
                            @endif
                        </td>
                        <td class="col-amount">${{ number_format($paidPrice, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 30px 0; color: #999999; font-size: 12px;">
                            No hay suscripciones para mostrar
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- FOOTER --}}
    <div class="report-footer">
        <div class="footer-left">
            <span>Reporte generado automáticamente</span>
            <span>|</span>
            <span>Total: {{ $totalSuscripciones }} suscripciones</span>
            <span>|</span>
            <span>Activas: {{ $totalActivas }}</span>
        </div>
        <div class="footer-right">
            EtnoVox &bull; {{ $fechaGeneracion }}
        </div>
    </div>

</body>

</html>