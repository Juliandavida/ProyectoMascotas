@extends('layouts.app')

@section('title', 'Historial clínico')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Historial clínico</h2>
            <p class="text-muted mb-0">
                Información médica de {{ $mascota->name }}
            </p>
        </div>

        <a href="{{ route('historial.edit', $mascota) }}"
           class="btn btn-primary">
            <i class="bi bi-pencil"></i> Editar historial
        </a>
    </div>

    <div class="content-card p-4">
        <div class="row g-4">

            <div class="col-md-4">
                <strong>Peso</strong>
                <p>{{ $historial->weight !== null ? $historial->weight . ' kg' : 'No registrado' }}</p>
            </div>

            <div class="col-md-4">
                <strong>Esterilizada</strong>
                <p>{{ $historial->sterilized ? 'Sí' : 'No' }}</p>
            </div>

            <div class="col-md-6">
                <strong>Alergias</strong>
                <p>{{ $historial->allergies ?: 'No registradas' }}</p>
            </div>

            <div class="col-md-6">
                <strong>Enfermedades o condiciones médicas</strong>
                <p>{{ $historial->medical_conditions ?: 'No registradas' }}</p>
            </div>

            <div class="col-md-6">
                <strong>Vacunación</strong>
                <p>{{ $historial->vaccinations ?: 'No registrada' }}</p>
            </div>

            <div class="col-md-6">
                <strong>Observaciones veterinarias</strong>
                <p>{{ $historial->observations ?: 'Sin observaciones' }}</p>
            </div>

        </div>
    </div>

    <a href="{{ route('mascotas.index') }}"
       class="btn btn-secondary mt-3">
        Volver a mascotas
    </a>

</div>
@endsection
