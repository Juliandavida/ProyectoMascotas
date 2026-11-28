@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h2>Registrar historial clínico</h2>
        <p class="text-muted">Mascota: {{ $mascota->name }}</p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('historial.store', $mascota) }}" method="POST">
                @csrf

                @include('clinical-history._form')

                <button type="submit" class="btn btn-primary">Guardar historial</button>
                <a href="{{ route('mascotas.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>
@endsection
