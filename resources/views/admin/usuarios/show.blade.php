{{-- resources/views/admin/usuarios/show.blade.php --}}
@extends('layouts.admin')

@section('title', 'Detalles de Usuario - EtnoVox Admin')

@section('content')
    <div class="user-detail-wrapper">
        {{-- Botón volver --}}
        <a href="{{ route('admin.usuarios.index') }}" class="back-link">
            <i class="bi bi-arrow-left"></i>
            <span>Volver a usuarios</span>
        </a>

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

        {{-- HEADER DEL USUARIO --}}
        <div class="user-profile-header">
            <div class="user-profile-main">
                @if ($user->avatar)
                    <img src="{{ $user->avatar }}" alt="Foto de perfil" class="user-avatar-large">
                @else
                    <div class="user-avatar-large">
                        {{ Str::limit($user->name, 2, '') }}
                    </div>
                @endif
                <div class="user-profile-info">
                    <div class="user-profile-name">
                        <h1>{{ $user->name }}</h1>
                        @if ($user->isSuspended())
                            <span class="badge-status badge-suspended">
                                <i class="bi bi-slash-circle"></i> Suspendido
                            </span>
                        @endif
                    </div>
                    <div class="user-profile-meta">
                        <span class="meta-item">
                            <i class="bi bi-envelope"></i>
                            {{ $user->email }}
                        </span>
                        <span class="meta-item">
                            <i class="bi bi-calendar3"></i>
                            Registrado: {{ $user->created_at->format('d/m/Y H:i') }}
                        </span>
                        {{-- <span class="meta-item">
                            @if ($user->email_verified_at)
                                <span style="color: #34d399;">
                                    <i class="bi bi-check-circle-fill"></i> Verificado
                                </span>
                            @else
                                <span style="color: #f87171;">
                                    <i class="bi bi-x-circle-fill"></i> No verificado
                                </span>
                            @endif
                        </span> --}}
                        <span class="meta-item">
                            <i class="bi bi-hash"></i>
                            ID: #{{ $user->id }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="user-profile-actions">
                <a href="{{ route('admin.usuarios.edit', $user) }}" class="btn-action btn-edit">
                    <i class="bi bi-pencil"></i> Editar
                </a>

                @if ($user->hasActiveSubscription())
                    <form method="POST" action="{{ route('admin.usuarios.cancel-subscription', $user) }}"
                        class="inline-form">
                        @csrf
                        <button type="submit" class="btn-action btn-warning"
                            onclick="return confirm('¿Cancelar suscripción de este usuario?');">
                            <i class="bi bi-x-circle"></i> Cancelar {{ $user->subscription->plan->name }}
                        </button>
                    </form>
                @endif

                @if ($user->isSuspended())
                    <form method="POST" action="{{ route('admin.usuarios.unsuspend', $user) }}" class="inline-form">
                        @csrf
                        <button type="submit" class="btn-action btn-success">
                            <i class="bi bi-check-circle"></i> Reactivar
                        </button>
                    </form>
                @elseif($user->id !== auth()->id())
                    <form method="POST" action="{{ route('admin.usuarios.suspend', $user) }}" class="inline-form">
                        @csrf
                        <input type="hidden" name="reason" value="Suspendido por administrador">
                        <button type="submit" class="btn-action btn-danger"
                            onclick="return confirm('¿Suspender este usuario?');">
                            <i class="bi bi-slash-circle"></i> Suspender
                        </button>
                    </form>
                @endif

                {{--  BOTÓN ELIMINAR - SOLO SI ESTÁ SUSPENDIDO --}}
                @if ($user->id !== auth()->id() && !$user->isAdmin() && $user->isSuspended())
                    <form method="POST" action="{{ route('admin.usuarios.destroy', $user) }}" class="inline-form"
                        onsubmit="return confirm('¿ELIMINAR PERMANENTEMENTE este usuario? Esta acción no se puede deshacer.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-action btn-destroy">
                            <i class="bi bi-trash3"></i> Eliminar
                        </button>
                    </form>
                @elseif($user->id !== auth()->id() && !$user->isAdmin() && !$user->isSuspended())
                    {{--  BOTÓN DESHABILITADO (no suspendido) --}}
                    <button type="button" class="btn-action btn-destroy" disabled
                        style="opacity: 0.5; cursor: not-allowed;"
                        title="Primero debes suspender al usuario para poder eliminarlo">
                        <i class="bi bi-trash3"></i> Eliminar (requiere suspensión)
                    </button>
                @endif
            </div>
        </div>

        {{-- GRID DE INFORMACIÓN --}}
        <div class="info-grid">

            {{-- Información Personal --}}
            <div class="info-card">
                <div class="card-header">
                    <i class="bi bi-person-circle"></i>
                    <h3>Información Personal</h3>
                </div>
                <div class="card-body">
                    <div class="info-row">
                        <span class="info-label">Nombre</span>
                        <span class="info-value">{{ $user->name }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Email</span>
                        <span class="info-value">{{ $user->email }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Rol</span>
                        <span class="info-value"><span
                                class="badge-role">{{ $user->role->name ?? 'Sin rol' }}</span></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">ID</span>
                        <span class="info-value">#{{ $user->id }}</span>
                    </div>
                    @if ($user->isSuspended())
                        <div class="info-row">
                            <span class="info-label">Motivo suspensión</span>
                            <span class="info-value"
                                style="color: #f87171;">{{ $user->suspension_reason ?? 'Sin motivo especificado' }}</span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Suscripción --}}
            <div class="info-card">
                <div class="card-header">
                    <i class="bi bi-credit-card"></i>
                    <h3>Suscripción</h3>
                </div>
                <div class="card-body">
                    @if ($user->hasActiveSubscription())
                        @php $sub = $user->subscription; @endphp
                        <div class="info-row">
                            <span class="info-label">Plan</span>
                            <span class="info-value"><span class="badge-plan badge-pro"><i class="bi bi-star-fill"></i>
                                    {{ $sub->plan->name }}</span></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Precio</span>
                            <span class="info-value">${{ number_format($sub->plan->price, 2) }} MXN</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Inicio</span>
                            <span class="info-value">{{ $sub->starts_at ? $sub->starts_at->format('d/m/Y') : '-' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Vencimiento</span>
                            <span
                                class="info-value">{{ $sub->expires_at ? $sub->expires_at->format('d/m/Y') : '-' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Estado</span>
                            <span class="info-value">
                                <span class="badge-status badge-active"><i class="bi bi-check-circle-fill"></i>
                                    Activa</span>
                                @if ($sub->canceled_at)
                                    <span class="badge-status badge-cancelled" style="margin-left: 8px;">
                                        <i class="bi bi-clock"></i> Cancelada el {{ $sub->canceled_at->format('d/m/Y') }}
                                    </span>
                                @endif
                            </span>
                        </div>
                    @else
                        <div class="empty-state-card">
                            <i class="bi bi-box"></i>
                            <p>Usuario en plan <strong>Freemium</strong></p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Uso de Traducciones --}}
            <div class="info-card">
                <div class="card-header">
                    <i class="bi bi-translate"></i>
                    <h3>Traducciones</h3>
                </div>
                <div class="card-body">
                    @php
                        $voice = $user->translationUsage()->where('type', 'voice')->first();
                        $text = $user->translationUsage()->where('type', 'text')->first();
                        $voiceLimit = $voice->limit ?? 0;
                        $voiceUsed = $voice->used ?? 0;
                        $textLimit = $text->limit ?? 0;
                        $textUsed = $text->used ?? 0;
                    @endphp

                    {{-- Voz --}}
                    <div class="usage-section">
                        <div class="usage-header">
                            <span class="usage-icon"><i class="bi bi-mic"></i></span>
                            <span class="usage-label">Voz a Voz</span>
                            @if ($voiceLimit == 0)
                                <span class="usage-unlimited"><i class="bi bi-infinity"></i> Ilimitado</span>
                            @endif
                        </div>
                        @if ($voiceLimit > 0)
                            <div class="usage-bar">
                                <div class="usage-bar-track">
                                    <div class="usage-bar-fill"
                                        style="width: {{ $voiceLimit > 0 ? min(100, ($voiceUsed / $voiceLimit) * 100) : 0 }}%; background: {{ $voiceUsed / $voiceLimit > 0.8 ? '#f87171' : '#34d399' }};">
                                    </div>
                                </div>
                                <span class="usage-count">{{ $voiceUsed }}/{{ $voiceLimit }}</span>
                            </div>
                        @endif
                    </div>

                    {{-- Texto --}}
                    <div class="usage-section">
                        <div class="usage-header">
                            <span class="usage-icon"><i class="bi bi-pencil"></i></span>
                            <span class="usage-label">Texto a Texto</span>
                            @if ($textLimit == 0)
                                <span class="usage-unlimited"><i class="bi bi-infinity"></i> Ilimitado</span>
                            @endif
                        </div>
                        @if ($textLimit > 0)
                            <div class="usage-bar">
                                <div class="usage-bar-track">
                                    <div class="usage-bar-fill"
                                        style="width: {{ $textLimit > 0 ? min(100, ($textUsed / $textLimit) * 100) : 0 }}%; background: {{ $textUsed / $textLimit > 0.8 ? '#f87171' : '#34d399' }};">
                                    </div>
                                </div>
                                <span class="usage-count">{{ $textUsed }}/{{ $textLimit }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Resumen de Pagos --}}
            <div class="info-card">
                <div class="card-header">
                    <i class="bi bi-cash-stack"></i>
                    <h3>Resumen de Pagos</h3>
                </div>
                <div class="card-body">
                    @php
                        $totalPagado = $user->transactions()->where('status', 'approved')->sum('amount');
                        $totalTransacciones = $user->transactions()->count();
                        $ultimoPago = $user->transactions()->where('status', 'approved')->latest()->first();
                    @endphp
                    <div class="payment-summary">
                        <div class="payment-stat">
                            <span class="stat-label">Total Pagado</span>
                            <span class="stat-value">${{ number_format($totalPagado, 2) }}</span>
                        </div>
                        <div class="payment-stat">
                            <span class="stat-label">Transacciones</span>
                            <span class="stat-value">{{ $totalTransacciones }}</span>
                        </div>
                        <div class="payment-stat" style="grid-column: span 2;">
                            <span class="stat-label">Último Pago</span>
                            <span class="stat-value">
                                @if ($ultimoPago)
                                    {{ $ultimoPago->created_at->format('d/m/Y H:i') }} -
                                    <strong>${{ number_format($ultimoPago->amount, 2) }}</strong>
                                    <span class="badge-status badge-active" style="font-size: 10px; padding: 2px 10px;">
                                        <i class="bi bi-check-circle-fill"></i> Aprobado
                                    </span>
                                @else
                                    <span style="color: var(--text-muted);">Sin pagos registrados</span>
                                @endif
                            </span>
                        </div>
                    </div>
                    {{-- <div class="payment-action">
                        <a href="{{ route('payment.historial') }}?user={{ $user->id }}" class="btn-link">
                            <i class="bi bi-list-ul"></i> Ver Historial Completo
                        </a>
                    </div> --}}
                </div>
            </div>
        </div>

        {{-- ÚLTIMAS TRANSACCIONES --}}
        <div class="transactions-card">
            <div class="card-header">
                <i class="bi bi-clock-history"></i>
                <h3>Últimas Transacciones</h3>
                @if ($user->transactions()->count() > 5)
                    <a href="{{ route('admin.transacciones.index', ['search' => $user->email]) }}" class="btn-link-sm">
                        Ver todas <i class="bi bi-chevron-right"></i>
                    </a>
                @endif
            </div>
            <div class="card-body">
                @php $transactions = $user->transactions()->latest()->take(5)->get(); @endphp
                @if ($transactions->count() > 0)
                    <div class="table-responsive">
                        <table class="transactions-table">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Concepto</th>
                                    <th>Monto</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($transactions as $transaction)
                                    <tr>
                                        <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                                        <td>{{ $transaction->description ?? 'Suscripción' }}</td>
                                        <td><strong>${{ number_format($transaction->amount, 2) }}</strong></td>
                                        <td>
                                            @php
                                                $statusClass = '';
                                                $statusIcon = '';
                                                $statusText = '';
                                                
                                                switch ($transaction->status) {
                                                    case 'approved':
                                                        $statusClass = 'badge-active';
                                                        $statusIcon = 'bi-check-circle-fill';
                                                        $statusText = 'Aprobado';
                                                        break;
                                                    case 'pending':
                                                        $statusClass = 'badge-pending';
                                                        $statusIcon = 'bi-clock';
                                                        $statusText = 'Pendiente';
                                                        break;
                                                    case 'rejected':
                                                        $statusClass = 'badge-cancelled';
                                                        $statusIcon = 'bi-x-circle-fill';
                                                        $statusText = 'Rechazado';
                                                        break;
                                                    case 'cancelled':
                                                        $statusClass = 'badge-cancelled';
                                                        $statusIcon = 'bi-x-circle-fill';
                                                        $statusText = 'Cancelado';
                                                        break;
                                                    case 'refunded':
                                                        $statusClass = 'badge-cancelled';
                                                        $statusIcon = 'bi-arrow-counterclockwise';
                                                        $statusText = 'Reembolsado';
                                                        break;
                                                    default:
                                                        $statusClass = 'badge-pending';
                                                        $statusIcon = 'bi-clock';
                                                        $statusText = ucfirst($transaction->status);
                                                }
                                            @endphp
                                            <span class="badge-status {{ $statusClass }}">
                                                <i class="bi {{ $statusIcon }}"></i>
                                                {{ $statusText }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty-state-card">
                        <i class="bi bi-receipt"></i>
                        <p>No hay transacciones registradas</p>
                        <span class="empty-hint">Este usuario aún no ha realizado pagos</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection