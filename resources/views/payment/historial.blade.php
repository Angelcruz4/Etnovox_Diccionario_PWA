{{-- resources/views/payment/historial.blade.php --}}
@extends('layouts.base')
@section('title', 'Historial de Pagos | EtnoVox')
@section('contenido')
<div class="settings-wrapper" style="max-width: 800px;">
    <a href="{{ route('admin_cuenta') }}" class="btn-circle-back" aria-label="Volver">
        <i class="bi bi-arrow-left" aria-hidden="true"></i>
    </a>
    <h1 class="settings-title">Historial de Pagos</h1>

    <div class="admin-table-wrap">
        <table class="admin-table" style="min-width: auto;">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Concepto</th>
                    <th>Monto</th>
                    <th>Método</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions ?? [] as $transaction)
                    <tr>
                        <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $transaction->description ?? 'Suscripción' }}</td>
                        <td><strong>${{ number_format($transaction->amount, 2) }}</strong></td>
                        <td>
                            <span style="font-size: 13px; color: var(--text-muted);">
                                @php
                                    $method = $transaction->payment_method ?? 'Desconocido';
                                    $methodIcon = 'bi-credit-card';
                                    switch (strtolower($method)) {
                                        case 'paypal':
                                            $methodIcon = 'bi-paypal';
                                            break;
                                        case 'credit_card':
                                        case 'creditcard':
                                            $methodIcon = 'bi-credit-card';
                                            break;
                                        case 'oxxo':
                                            $methodIcon = 'bi-shop';
                                            break;
                                        case 'mercadopago':
                                            $methodIcon = 'bi-cash';
                                            break;
                                    }
                                @endphp
                                <i class="bi {{ $methodIcon }}"></i>
                                {{ ucfirst($method) }}
                            </span>
                        </td>
                        <td>
                            @php
                                $statusClass = '';
                                $statusIcon = '';
                                $statusText = '';
                                
                                switch ($transaction->status) {
                                    case 'approved':
                                        $statusClass = 'status-active';
                                        $statusIcon = 'bi-check-circle-fill';
                                        $statusText = 'Aprobado';
                                        break;
                                    case 'pending':
                                        $statusClass = 'status-trial';
                                        $statusIcon = 'bi-clock';
                                        $statusText = 'Pendiente';
                                        break;
                                    case 'rejected':
                                        $statusClass = 'status-cancelled';
                                        $statusIcon = 'bi-x-circle-fill';
                                        $statusText = 'Rechazado';
                                        break;
                                    case 'cancelled':
                                        $statusClass = 'status-cancelled';
                                        $statusIcon = 'bi-x-circle-fill';
                                        $statusText = 'Cancelado';
                                        break;
                                    case 'refunded':
                                        $statusClass = 'status-cancelled';
                                        $statusIcon = 'bi-arrow-counterclockwise';
                                        $statusText = 'Reembolsado';
                                        break;
                                    default:
                                        $statusClass = 'status-trial';
                                        $statusIcon = 'bi-clock';
                                        $statusText = ucfirst($transaction->status);
                                }
                            @endphp
                            <span class="status-chip {{ $statusClass }}">
                                <i class="bi {{ $statusIcon }}"></i>
                                {{ $statusText }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 40px 0; color: var(--text-muted);">
                            <i class="bi bi-receipt" style="font-size: 40px; display: block; margin-bottom: 12px; opacity: 0.3;"></i>
                            No hay transacciones registradas
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(isset($transactions) && $transactions->hasPages())
        <div class="pagination-container" style="margin-top: 16px;">
            <div class="pagination-info">
                <span style="color: var(--text-muted); font-size: 13px;">
                    Mostrando {{ $transactions->firstItem() ?? 0 }} - {{ $transactions->lastItem() ?? 0 }} de {{ $transactions->total() }} transacciones
                </span>
            </div>
            <div class="pagination-controls">
                {{ $transactions->links('vendor.pagination.custom') }}
            </div>
        </div>
    @endif
</div>

<style>
    .pagination-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }

    .pagination-info {
        color: var(--text-muted);
        font-size: 14px;
    }

    .pagination-controls {
        display: flex;
        align-items: center;
    }
</style>
@endsection