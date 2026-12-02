{{-- resources/views/admin/planes/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Planes - EtnoVox Admin')

@section('content')
    <div class="plans-admin-wrapper">

        {{-- NOTIFICACIONES DE ÉXITO, ERROR, ADVERTENCIA E INFORMACIÓN --}}
        @if(session('success'))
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

        @if(session('error'))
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

        @if(session('warning'))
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

        @if(session('info'))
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

        {{-- Header --}}
        <div class="plans-header">
            <div class="plans-header-left">
                <h1 class="plans-title">Planes</h1>
                <span class="plans-total">{{ $plans->count() }} planes</span>
            </div>
            <div class="plans-header-actions">
                <a href="{{ route('admin.planes.create') }}" class="btn-primary-action">
                    <i class="bi bi-plus-lg"></i>
                    <span>Nuevo Plan</span>
                </a>
            </div>
        </div>

        {{-- Grid de Planes --}}
        <div class="plans-grid-container">
            @forelse($plans as $plan)
                <div
                    class="plan-card-admin {{ $plan->slug === 'freemium' ? 'plan-freemium' : ($plan->slug === 'pro' ? 'plan-pro' : '') }}">
                    {{-- Badge --}}
                    <div class="plan-badge">
                        @if ($plan->price === '0.00')
                            <span class="badge-free">Gratuito</span>
                        @elseif($plan->price > '0.00')
                            <span class="badge-pro">De pago</span>
                        @else
                            <span class="badge-custom">{{ $plan->name }}</span>
                        @endif
                    </div>

                    {{-- Información del plan --}}
                    <div class="plan-content">
                        <h2 class="plan-name">{{ $plan->name }}</h2>
                        <p class="plan-description">{{ $plan->description ?? 'Sin descripción' }}</p>

                        <div class="plan-price-box">
                            @if ($plan->price == 0)
                                <span class="plan-price-free">Gratuito</span>
                            @else
                                <span class="plan-price-amount">${{ number_format($plan->price, 2) }}</span>
                                <span class="plan-price-period">/ mes</span>
                            @endif
                        </div>

                        {{-- Características --}}
                        <div class="plan-features-list">
                            <div class="feature-item">
                                <i class="bi bi-mic"></i>
                                <span>
                                    @if ($plan->voice_limit == 0)
                                        <span class="feature-unlimited">Ilimitado</span>
                                    @else
                                        {{ $plan->voice_limit }} traducciones de voz
                                    @endif
                                </span>
                            </div>
                            <div class="feature-item">
                                <i class="bi bi-pencil"></i>
                                <span>
                                    @if ($plan->text_limit == 0)
                                        <span class="feature-unlimited">Ilimitado</span>
                                    @else
                                        {{ $plan->text_limit }} traducciones de texto
                                    @endif
                                </span>
                            </div>
                        </div>

                        {{-- Estado --}}
                        <div class="plan-status">
                            @if ($plan->slug === 'freemium')

                            @else
                            <span class="status-chip {{ $plan->is_active ? 'status-active' : 'status-cancelled' }}">
                                <i class="bi {{ $plan->is_active ? 'bi-check-circle-fill' : 'bi-x-circle-fill' }}"></i>
                                {{ $plan->is_active ? 'Activo' : 'Inactivo' }}
                            </span>
                            @endif
                            
                            @if ($plan->slug === 'freemium')
                                <span class="status-chip status-default">
                                    <i class="bi bi-star-fill"></i> Por defecto
                                </span>
                            @endif
                        </div>

                        {{-- Acciones --}}
                        <div class="plan-actions">
                            <a href="{{ route('admin.planes.edit', $plan->id) }}" class="btn-edit-plan">
                                <i class="bi bi-pencil"></i> Editar
                            </a>
                            
                            {{-- ✅ Botón Eliminar - Solo para planes NO protegidos --}}
                            @if(!$plan->isProtected())
                                <form method="POST" action="{{ route('admin.planes.destroy', $plan->id) }}" 
                                      style="display: inline; width: 100%; margin-top: 8px;"
                                      onsubmit="return confirm('¿Estás seguro de eliminar el plan "{{ $plan->name }}"? Esta acción no se puede deshacer.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete-plan">
                                        <i class="bi bi-trash3"></i> Eliminar
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="empty-state-plans">
                    <i class="bi bi-tags"></i>
                    <p>No hay planes registrados</p>
                    <span class="empty-hint">Crea un nuevo plan para comenzar</span>
                </div>
            @endforelse
        </div>
    </div>
@endsection
