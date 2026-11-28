@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h2>Editar historial clínico</h2>
        <p class="text-muted">Mascota: {{ $mascota->name }}</p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('historial.update', $mascota) }}" method="POST">
                @csrf
                @method('PUT')

                @include('clinical-history._form')

                <button type="submit" class="btn btn-primary">Actualizar historial</button>
                <a href="{{ route('historial.show', $mascota) }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>
@endsection
