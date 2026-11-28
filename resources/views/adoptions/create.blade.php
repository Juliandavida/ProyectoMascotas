@extends('layouts.app')

@section('title', 'Solicitar adopción')

@section('content')
<div class="container-fluid">
    <h2 class="fw-bold mb-2">Solicitar adopción</h2>
    <p class="text-muted">Estás solicitando adoptar a {{ $mascota->name }}.</p>

    <div class="content-card p-4">
        <form action="{{ route('adopciones.store', $mascota) }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Tipo de vivienda</label>
                <select name="housing_type" class="form-select" required>
                    <option value="">Selecciona una opción</option>
                    <option value="house" @selected(old('housing_type') === 'house')>Casa</option>
                    <option value="apartment" @selected(old('housing_type') === 'apartment')>Apartamento</option>
                    <option value="other" @selected(old('housing_type') === 'other')>Otro</option>
                </select>
                @error('housing_type') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">¿Tienes otras mascotas?</label>
                <select name="has_other_pets" class="form-select">
                    <option value="0" @selected(old('has_other_pets', '0') == '0')>No</option>
                    <option value="1" @selected(old('has_other_pets') == '1')>Sí</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Experiencia con animales</label>
                <textarea name="experience" class="form-control" rows="3" minlength="10" maxlength="2000" required>{{ old('experience') }}</textarea>
                @error('experience') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">¿Por qué deseas adoptar esta mascota?</label>
                <textarea name="message" class="form-control" rows="4" maxlength="3000">{{ old('message') }}</textarea>
                @error('message') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <button class="btn btn-primary">Enviar solicitud</button>
            <a href="{{ route('catalog.show', $mascota) }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection
