
@extends('layouts.app')

@section('title', 'Registrar mascota')

@section('content')
<div class="mb-4">
    <a href="{{ route('mascotas.index') }}" class="text-decoration-none">
        <i class="bi bi-arrow-left"></i> Volver a mascotas
    </a>
    <h2 class="fw-bold mt-3">Registrar mascota</h2>
    <p class="text-muted">Completa la información del animal.</p>
</div>

<div class="content-card">
   <form action="{{ route('mascotas.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nombre *</label>
                <input type="text" name="name" class="form-control"
                       value="{{ old('name') }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Especie *</label>
                <select name="species" class="form-select" required>
                    <option value="">Seleccionar</option>
                    <option value="Perro">Perro</option>
                    <option value="Gato">Gato</option>
                    <option value="Otro">Otro</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Raza</label>
                <input type="text" name="breed" class="form-control">
            </div>

            <div class="col-md-6">
                <label class="form-label">Sexo *</label>
                <select name="sex" class="form-select" required>
                    <option value="">Seleccionar</option>
                    <option value="Macho">Macho</option>
                    <option value="Hembra">Hembra</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Fecha de nacimiento</label>
                <input type="date" name="birth_date" class="form-control" max="{{ now()->toDateString() }}">
            </div>

            <div class="col-md-6">
                <label class="form-label">Tamaño</label>
                <select name="size" class="form-select">
                    <option value="">Seleccionar</option>
                    <option value="Pequeño">Pequeño</option>
                    <option value="Mediano">Mediano</option>
                    <option value="Grande">Grande</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Estado *</label>
                <select name="status" class="form-select" required>
                    <option value="available">Disponible</option>
                    <option value="reserved">Reservada</option>
                    <option value="adopted">Adoptada</option>
                </select>
            </div>

            <div class="col-12">
                <label class="form-label">Descripción</label>
                <textarea name="description" rows="4"
                          class="form-control"></textarea>
            </div>
        </div>

        <div class="col-12">
            <label class="form-label">Fotografía de la mascota</label>
            <input type="file" name="photo" class="form-control"
                accept=".jpg,.jpeg,.png,.webp">
            <small class="text-muted">Formatos JPG, PNG o WEBP. Máximo 5 MB.</small>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Guardar mascota
            </button>
            <a href="{{ route('mascotas.index') }}"
               class="btn btn-light">Cancelar</a>
        </div>
    </form>
</div>
@endsection
