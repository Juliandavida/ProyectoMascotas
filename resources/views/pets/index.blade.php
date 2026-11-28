@extends('layouts.app')

@section('title', 'Mascotas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Mascotas</h2>
        <p class="text-muted mb-0">Administra los animales del refugio.</p>
    </div>

    <a href="{{ route('mascotas.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Registrar mascota
    </a>
</div>

<div class="content-card">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Especie</th>
                    <th>Raza</th>
                    <th>Sexo</th>
                    <th>Estado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mascotas as $mascota)
                    <tr>
                        <td class="fw-semibold">{{ $mascota->name }}</td>
                        <td>{{ $mascota->species }}</td>
                        <td>{{ $mascota->breed ?? 'Sin especificar' }}</td>
                        <td>{{ $mascota->sex }}</td>
                        <td>
                            @if($mascota->status === 'available')
                                <span class="badge bg-success">Disponible</span>
                            @elseif($mascota->status === 'reserved')
                                <span class="badge bg-warning text-dark">Reservada</span>
                            @else
                                <span class="badge bg-secondary">Adoptada</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('historial.show', $mascota) }}"
                               class="btn btn-sm btn-info">
                                <i class="bi bi-clipboard2-pulse"></i>
                                Historial clínico
                            </a>

                            <a href="{{ route('mascotas.edit', $mascota) }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form action="{{ route('mascotas.destroy', $mascota) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('¿Seguro que deseas eliminar esta mascota?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-heart fs-1 d-block mb-2"></i>
                            Todavía no hay mascotas registradas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $mascotas->links() }}
</div>
@endsection
