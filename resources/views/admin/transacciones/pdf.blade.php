<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Transacciones</title>
    <style>
        /* ============================================
        ESTILOS PARA PDF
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

        /* ============================================
        TABLA DE TRANSACCIONES
        ============================================ */
        .table-container {
            width: 100%;
            overflow-x: auto;
        }

        .transactions-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
        }

        .transactions-table thead {
            background: #333333;
            color: #ffffff;
        }

        .transactions-table thead th {
            padding: 8px 10px;
            text-align: left;
            font-weight: 600;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }

        .transactions-table tbody tr {
            border-bottom: 1px solid #e8e8e8;
        }

        .transactions-table tbody tr:hover {
            background: #f8f8f8;
        }

        .transactions-table tbody td {
            padding: 7px 10px;
            vertical-align: middle;
            word-break: break-word;
            max-width: 150px;
        }

        /* Columnas específicas */
        .col-id {
            width: 6%;
            font-weight: 600;
            /* color: #666666; */
            font-size: 9px;
        }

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

        .col-amount {
            width: 12%;
            text-align: left;
            font-weight: 700;
            /* color: #1a1a1a; */
            font-size: 11px;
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

        .status-approved {
            background: #e6f7ed;
            color: #22a65e;
        }

        .status-pending {
            background: #fff3e6;
            color: #e68a2e;
        }

        .status-rejected {
            background: #fde6e6;
            color: #d93030;
        }

        .col-date {
            width: 16%;
            /* color: #666666; */
            font-size: 9px;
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

            .transactions-table tbody td {
                word-break: break-word;
                overflow-wrap: break-word;
            }

            .col-user .user-email {
                font-size: 8px;
            }
        }

        /* Para pantallas pequeñas (cuando se ve el PDF en pantalla) */
        @media screen and (max-width: 768px) {
            .transactions-table {
                font-size: 9px;
            }

            .transactions-table thead th,
            .transactions-table tbody td {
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
        }

        /* Para emails muy largos */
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
                // ✅ Convertir imagen a base64 para PDF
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
                <h1>Reporte de Transacciones</h1>
                <div class="subtitle">Reporte generado el {{ $fechaGeneracion }}</div>
            </div>
        </div>
        <div class="report-header-right">
            <strong>EtnoVox</strong><br>
            {{ $fechaGeneracion }}<br>
            Total: {{ $totalRegistros }} transacciones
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
                <span class="no-filters">No se aplicaron filtros - Mostrando todas las transacciones</span>
            @endif
        </div>
    </div>

    {{-- ESTADÍSTICAS --}}
    <div class="stats-summary">
        <div class="stat-box">
            <div class="stat-label">Total General</div>
            <div class="stat-value">${{ number_format($totalGeneral, 2) }}</div>
        </div>
        <div class="stat-box">
            <div class="stat-label">Aprobadas</div>
            <div class="stat-value green">{{ $totalAprobadas }}</div>
        </div>
        <div class="stat-box">
            <div class="stat-label">Pendientes</div>
            <div class="stat-value orange">{{ $totalPendientes }}</div>
        </div>
        <div class="stat-box">
            <div class="stat-label">Rechazadas</div>
            <div class="stat-value red">{{ $totalRechazadas }}</div>
        </div>
        <div class="stat-box">
            <div class="stat-label">Total Registros</div>
            <div class="stat-value">{{ $totalRegistros }}</div>
        </div>
    </div>

    {{-- TABLA DE TRANSACCIONES --}}
    <div class="table-container">
        <table class="transactions-table">
            <thead>
                <tr>
                    <th class="col-id">ID</th>
                    <th class="col-user">Usuario</th>
                    <th class="col-plan">Plan</th>
                    <th class="col-amount">Monto</th>
                    <th class="col-status">Estado</th>
                    <th class="col-date">Fecha</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $transaction)
                    <tr>
                        <td class="col-id">#{{ $transaction->id }}</td>
                        <td class="col-user">
                            <span class="user-name">{{ $transaction->user->name ?? 'N/A' }}</span>
                            <span class="user-email">{{ $transaction->user->email ?? 'N/A' }}</span>
                        </td>
                        <td class="col-plan">
                            <span class="plan-badge">{{ $transaction->subscription->plan->name ?? 'N/A' }}</span>
                        </td>
                        <td class="col-amount">${{ number_format($transaction->amount, 2) }}</td>
                        <td class="col-status">
                            <span
                                class="status-badge 
                                {{ $transaction->status === 'approved'
                                    ? 'status-approved'
                                    : ($transaction->status === 'pending'
                                        ? 'status-pending'
                                        : 'status-rejected') }}">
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
                        <td class="col-date">{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    @empty
                        <tr>
                            <td colspan="6"
                                style="text-align: center; padding: 30px 0; color: #999999; font-size: 12px;">
                                No hay transacciones para mostrar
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
                <span>Total: ${{ number_format($totalGeneral, 2) }}</span>
                <span>|</span>
                <span>{{ $totalRegistros }} transacciones</span>
            </div>
            <div class="footer-right">
                EtnoVox &bull; {{ $fechaGeneracion }}
            </div>
        </div>

    </body>

    </html>
