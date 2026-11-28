@extends('layouts.app')

@section('title', 'Editar mascota')

@section('content')
<div class="mb-4">
    <a href="{{ route('mascotas.index') }}" class="text-decoration-none">
        <i class="bi bi-arrow-left"></i> Volver a mascotas
    </a>
    <h2 class="fw-bold mt-3">Editar mascota</h2>
    <p class="text-muted">Modifica la información de {{ $mascota->name }}.</p>
</div>

{{-- ===================== DATOS DE LA MASCOTA ===================== --}}
<div class="content-card">
    <form action="{{ route('mascotas.update', $mascota) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nombre *</label>
                <input type="text" name="name" class="form-control"
                       value="{{ old('name', $mascota->name) }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Especie *</label>
                <input type="text" name="species" class="form-control"
                       value="{{ old('species', $mascota->species) }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Raza</label>
                <input type="text" name="breed" class="form-control"
                       value="{{ old('breed', $mascota->breed) }}">
            </div>

            <div class="col-md-6">
                <label class="form-label">Sexo *</label>
                <select name="sex" class="form-select" required>
                    <option value="Macho" @selected(old('sex', $mascota->sex) == 'Macho')>Macho</option>
                    <option value="Hembra" @selected(old('sex', $mascota->sex) == 'Hembra')>Hembra</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Fecha de nacimiento</label>
                <input type="date" name="birth_date" class="form-control" max="{{ now()->toDateString() }}"
                       value="{{ old('birth_date', $mascota->birth_date?->format('Y-m-d')) }}">
            </div>

            <div class="col-md-6">
                <label class="form-label">Tamaño</label>
                <select name="size" class="form-select">
                    <option value="">Seleccionar</option>
                    @foreach(['Pequeño', 'Mediano', 'Grande'] as $tamano)
                        <option value="{{ $tamano }}" @selected(old('size', $mascota->size) == $tamano)>
                            {{ $tamano }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Estado *</label>
                @if($estadoBloqueado)
                    <select class="form-select" disabled>
                        <option>{{ $mascota->status === 'adopted' ? 'Adoptada' : 'Reservada' }}</option>
                    </select>
                    <input type="hidden" name="status" value="{{ $mascota->status }}">
                    <small class="text-muted">
                        El estado lo controla el proceso de adopción y no se puede cambiar manualmente.
                    </small>
                @else
                    <select name="status" class="form-select" required>
                        <option value="available" @selected(old('status', $mascota->status) == 'available')>Disponible</option>
                        <option value="reserved" @selected(old('status', $mascota->status) == 'reserved')>Reservada</option>
                        <option value="adopted" @selected(old('status', $mascota->status) == 'adopted')>Adoptada</option>
                    </select>
                @endif
            </div>

            <div class="col-12">
                <label class="form-label">Descripción</label>
                <textarea name="description" rows="4" class="form-control">{{ old('description', $mascota->description) }}</textarea>
            </div>

            <div class="col-12">
                <label class="form-label">Foto de portada</label>

                @if($mascota->photo_path)
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $mascota->photo_path) }}"
                             alt="{{ $mascota->name }}"
                             style="width: 180px; height: 140px; object-fit: cover; border-radius: 12px;">
                    </div>
                @endif

                <input type="file" name="photo" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                <small class="text-muted">
                    Si no seleccionas otra imagen, se conservará la actual. Las demás fotos se administran en la galería de abajo.
                </small>
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Actualizar mascota
            </button>
            <a href="{{ route('mascotas.index') }}" class="btn btn-light">Cancelar</a>
        </div>
    </form>
</div>

{{-- ===================== GALERÍA DE FOTOS ===================== --}}
{{-- Va FUERA del formulario anterior: los formularios no se pueden anidar en HTML. --}}
@php
    $maxFotos  = \App\Http\Controllers\PetPhotoController::MAX_FOTOS;
    $totalGal  = $mascota->photos->count();
    $restantes = max($maxFotos - $totalGal, 0);
@endphp

<div class="content-card mt-4" id="galeria">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <h5 class="fw-bold mb-1">
                <i class="bi bi-images me-1"></i> Galería de fotos
            </h5>
            <p class="text-muted small mb-0">
                La portada se muestra primero; las demás aparecen en el carrusel del catálogo.
            </p>
        </div>
        <span class="badge bg-secondary">{{ $totalGal }} / {{ $maxFotos }} fotos adicionales</span>
    </div>

    <div class="row g-3 mb-4">

        {{-- Portada --}}
        @if($mascota->photo_path)
            <div class="col-6 col-md-3 col-lg-2">
                <div class="border rounded-3 overflow-hidden h-100">
                    <img src="{{ asset('storage/' . $mascota->photo_path) }}"
                         alt="Portada de {{ $mascota->name }}"
                         class="w-100"
                         style="height: 130px; object-fit: cover;">
                    <div class="p-2 text-center">
                        <span class="badge bg-primary">Portada</span>
                    </div>
                </div>
            </div>
        @endif

        {{-- Fotos adicionales --}}
        @foreach($mascota->photos as $foto)
            <div class="col-6 col-md-3 col-lg-2">
                <div class="border rounded-3 overflow-hidden h-100">
                    <img src="{{ asset('storage/' . $foto->path) }}"
                         alt="Foto de {{ $mascota->name }}"
                         class="w-100"
                         style="height: 130px; object-fit: cover;">

                    <div class="p-2 d-flex gap-1 justify-content-center">
                        <form action="{{ route('mascotas.fotos.cover', [$mascota, $foto]) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <button class="btn btn-sm btn-outline-primary" title="Usar como portada">
                                <i class="bi bi-star"></i>
                            </button>
                        </form>

                        <form action="{{ route('mascotas.fotos.destroy', [$mascota, $foto]) }}" method="POST"
                              onsubmit="return confirm('¿Eliminar esta fotografía?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" title="Eliminar foto">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach

        @if(!$mascota->photo_path && $totalGal === 0)
            <div class="col-12 text-muted">
                Esta mascota todavía no tiene fotografías.
            </div>
        @endif
    </div>

    {{-- Subir fotos --}}
    @if($restantes > 0)
        <form action="{{ route('mascotas.fotos.store', $mascota) }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf

            <label class="form-label">Agregar fotografías</label>
            <div class="row g-2">
                <div class="col-md-8">
                    <input type="file"
                           name="photos[]"
                           class="form-control"
                           accept=".jpg,.jpeg,.png,.webp"
                           multiple
                           required>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-upload me-1"></i> Subir fotos
                    </button>
                </div>
            </div>
            <small class="text-muted">
                Puedes seleccionar varias a la vez. JPG, PNG o WEBP, máximo 5 MB cada una.
                Puedes agregar {{ $restantes }} más.
            </small>
        </form>
    @else
        <div class="alert alert-warning mb-0">
            Alcanzaste el máximo de {{ $maxFotos }} fotos adicionales. Elimina alguna para agregar otra.
        </div>
    @endif
</div>
@endsection
