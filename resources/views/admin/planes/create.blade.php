{{-- resources/views/admin/planes/create.blade.php --}}
@extends('layouts.admin')

@section('title', 'Crear Plan - EtnoVox Admin')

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
                    <i class="bi bi-plus-circle"></i>
                    Crear Nuevo Plan
                </h1>
                <span class="edit-plan-hint">Crea un nuevo plan de suscripción para tus usuarios</span>
            </div>
        </div>

        {{-- Formulario --}}
        <form method="POST" action="{{ route('admin.planes.store') }}" class="edit-plan-form" id="createPlanForm">
            @csrf

            {{-- Información del plan --}}
            <div class="form-card">
                {{-- NOMBRE --}}
                <div class="form-group">
                    <label for="name" class="form-label">
                        <i class="bi bi-tag"></i>
                        Nombre del Plan <span class="text-danger">*</span>
                    </label>
                    <input type="text" id="name" name="name"
                        class="form-input @error('name') is-invalid @enderror" value="{{ old('name') }}" required autofocus
                        placeholder="Ej. Premium, Empresarial, etc." maxlength="50">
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
                        rows="3" placeholder="Describe las características principales del plan" maxlength="255">{{ old('description') }}</textarea>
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
                    <input type="number" id="price" name="price"
                        class="form-input @error('price') is-invalid @enderror" step="0.01" value="{{ old('price') }}"
                        required min="1" placeholder="69.00">
                    <span class="input-hint">⚠️ El precio debe ser mayor a 0 (cero) para planes de pago</span>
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
                            value="{{ old('voice_limit', 0) }}" required min="0">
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
                            class="form-input @error('text_limit') is-invalid @enderror" value="{{ old('text_limit', 0) }}"
                            required min="0">
                        <span class="input-hint">0 = Ilimitado</span>
                        @error('text_limit')
                            <div class="form-error">
                                <i class="bi bi-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                {{-- CHECKBOX ACTIVO --}}
                <div class="form-group-checkbox">
                    <div class="checkbox-wrapper">
                        <input type="checkbox" id="is_active" name="is_active" class="form-checkbox" value="1"
                            {{ old('is_active', true) ? 'checked' : '' }}>
                        <label for="is_active" class="checkbox-label">
                            <i class="bi bi-check-circle"></i>
                            Plan Activo
                            <span class="checkbox-hint">Los usuarios podrán ver y contratar este plan</span>
                        </label>
                    </div>
                </div>
            </div>

            {{-- Acciones --}}
            <div class="form-actions">
                <a href="{{ route('admin.planes.index') }}" class="btn-cancel">
                    <i class="bi bi-x"></i>
                    Cancelar
                </a>
                <button type="submit" class="btn-submit" id="submitButton">
                    <i class="bi bi-plus-circle"></i>
                    <span id="submitText">Crear Plan</span>
                </button>
            </div>
        </form>
    </div>
@endsection
