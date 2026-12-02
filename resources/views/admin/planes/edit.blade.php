{{-- resources/views/admin/planes/edit.blade.php --}}
@extends('layouts.admin')

@section('title', 'Editar Plan - EtnoVox Admin')

@section('content')
    <div class="edit-plan-wrapper">
        {{-- Header --}}
        <div class="edit-plan-header">
            <a href="{{ route('admin.planes.index') }}" class="btn-back-link">
                <i class="bi bi-arrow-left"></i>
                <span>Volver a planes</span>
            </a>
            <div class="edit-plan-title-wrapper">
                <h1 class="edit-plan-title">
                    <i class="bi bi-pencil-square"></i>
                    Editar Plan
                </h1>
                <span class="edit-plan-hint">Editando: <strong>{{ $plan->name }}</strong></span>
            </div>
        </div>

        {{-- Formulario --}}
        <form method="POST" action="{{ route('admin.planes.update', $plan) }}" class="edit-plan-form" id="editPlanForm">
            @csrf
            @method('PUT')

            {{-- Información del plan --}}
            <div class="form-card">

                {{-- NOMBRE --}}
                <div class="form-group">
                    <label for="name" class="form-label">
                        <i class="bi bi-tag"></i>
                        Nombre del Plan <span class="text-danger">*</span>
                    </label>
                    <input type="text" id="name" name="name"
                        class="form-input @error('name') is-invalid @enderror" value="{{ old('name', $plan->name) }}"
                        required autofocus placeholder="Ej. Pro, Premium, etc." maxlength="50">
                    @error('name')
                        <div class="form-error">
                            <i class="bi bi-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- DESCRIPCIÓN --}}
                <div class="form-group">
                    <label for="description" class="form-label">
                        <i class="bi bi-text-paragraph"></i>
                        Descripción
                    </label>
                    <textarea id="description" name="description" class="form-textarea @error('description') is-invalid @enderror"
                        rows="3" placeholder="Describe las características principales del plan" maxlength="255">{{ old('description', $plan->description) }}</textarea>
                    @error('description')
                        <div class="form-error">
                            <i class="bi bi-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- PRECIO --}}
                <div class="form-group">
                    <label for="price" class="form-label">
                        <i class="bi bi-currency-dollar"></i>
                        Precio (MXN) <span class="text-danger">*</span>
                    </label>
                    @if ($plan->slug !== 'freemium')
                        <input type="number" id="price" name="price"
                            class="form-input @error('price') is-invalid @enderror" step="0.01"
                            value="{{ old('price', $plan->price) }}" required min="0" placeholder="0.00">
                        <span class="input-hint">Ingresa el precio mensual en pesos mexicanos</span>
                    @else
                        <span class="input-hint text-muted">El plan Freemium es gratuito por defecto</span>
                    @endif
                    @error('price')
                        <div class="form-error">
                            <i class="bi bi-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- LÍMITES --}}
                <div class="form-row">
                    <div class="form-group form-group-half">
                        <label for="voice_limit" class="form-label">
                            <i class="bi bi-mic"></i>
                            Límite Voz
                        </label>
                        <input type="number" id="voice_limit" name="voice_limit"
                            class="form-input @error('voice_limit') is-invalid @enderror"
                            value="{{ old('voice_limit', $plan->voice_limit) }}" required min="0">
                        <span class="input-hint">0 = Ilimitado</span>
                        @error('voice_limit')
                            <div class="form-error">
                                <i class="bi bi-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group form-group-half">
                        <label for="text_limit" class="form-label">
                            <i class="bi bi-pencil"></i>
                            Límite Texto
                        </label>
                        <input type="number" id="text_limit" name="text_limit"
                            class="form-input @error('text_limit') is-invalid @enderror"
                            value="{{ old('text_limit', $plan->text_limit) }}" required min="0">
                        <span class="input-hint">0 = Ilimitado</span>
                        @error('text_limit')
                            <div class="form-error">
                                <i class="bi bi-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                @if ($plan->slug === 'freemium')
                @else
                    {{-- CHECKBOX ACTIVO --}}
                    <div class="form-group-checkbox">
                        <div class="checkbox-wrapper">
                            <input type="checkbox" id="is_active" name="is_active" class="form-checkbox" value="1"
                                {{ old('is_active', $plan->is_active) ? 'checked' : '' }}>
                            <label for="is_active" class="checkbox-label">
                                <i class="bi bi-check-circle"></i>
                                Plan Activo
                                <span class="checkbox-hint">Los usuarios podrán ver y contratar este plan</span>
                            </label>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Acciones --}}
            <div class="form-actions">
                <a href="{{ route('admin.planes.index') }}" class="btn-cancel">
                    <i class="bi bi-x"></i>
                    Cancelar
                </a>
                <button type="submit" class="btn-submit" id="submitButton">
                    <i class="bi bi-save"></i>
                    <span id="submitText">Guardar Cambios</span>
                </button>
            </div>
        </form>
    </div>

@endsection
