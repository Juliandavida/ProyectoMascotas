@extends('layouts.app')

@section('title', 'Historiales clínicos')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h2 class="fw-bold">Historiales clínicos</h2>
        <p class="text-muted mb-0">
            Consulta, registra y actualiza la información médica de cada mascota.
        </p>
    </div>

    {{-- Resumen --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="content-card">
                <div class="text-muted small">Mascotas registradas</div>
                <div class="fs-3 fw-bold">{{ $totalMascotas }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="content-card">
                <div class="text-muted small">Con historial clínico</div>
                <div class="fs-3 fw-bold text-success">{{ $conHistorial }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="content-card">
                <div class="text-muted small">Sin historial clínico</div>
                <div class="fs-3 fw-bold text-warning">{{ $sinHistorial }}</div>
            </div>
        </div>
    </div>

    <div class="content-card p-4">

        <form method="GET" action="{{ route('historial.index') }}" class="row g-3 mb-4">

            <div class="col-md-6">
                <label class="form-label">Buscar mascota</label>
                <input type="text"
                       name="buscar"
                       class="form-control"
                       placeholder="Nombre, especie o raza"
                       value="{{ request('buscar') }}">
            </div>

            <div class="col-md-3">
                <label class="form-label">Estado del historial</label>
                <select name="estado" class="form-select">
                    <option value="">Todos</option>
                    <option value="con" @selected(request('estado') === 'con')>Con historial</option>
                    <option value="sin" @selected(request('estado') === 'sin')>Sin historial</option>
                </select>
            </div>

            <div class="col-md-3 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search me-1"></i> Buscar
                </button>
                <a href="{{ route('historial.index') }}" class="btn btn-outline-secondary">
                    Limpiar
                </a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Mascota</th>
                        <th>Especie</th>
                        <th>Historial</th>
                        <th>Peso</th>
                        <th>Esterilizada</th>
                        <th>Actualizado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($mascotas as $mascota)
                        @php $historial = $mascota->clinicalHistory; @endphp
                        <tr>
                            <td class="fw-semibold">{{ $mascota->name }}</td>
                            <td>{{ $mascota->species }}</td>

                            <td>
                                @if($historial)
                                    <span class="badge bg-success">Registrado</span>
                                @else
                                    <span class="badge bg-warning text-dark">Sin historial</span>
                                @endif
                            </td>

                            <td>
                                {{ $historial && $historial->weight !== null ? $historial->weight . ' kg' : '—' }}
                            </td>

                            <td>
                                @if($historial)
                                    {{ $historial->sterilized ? 'Sí' : 'No' }}
                                @else
                                    —
                                @endif
                            </td>

                            <td>{{ $historial?->updated_at?->format('d/m/Y') ?? '—' }}</td>

                            <td class="text-end">
                                @if($historial)
                                    <a href="{{ route('historial.show', $mascota) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye me-1"></i> Ver
                                    </a>
                                    <a href="{{ route('historial.edit', $mascota) }}"
                                       class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-pencil me-1"></i> Editar
                                    </a>
                                @else
                                    <a href="{{ route('historial.create', $mascota) }}"
                                       class="btn btn-sm btn-primary">
                                        <i class="bi bi-plus-lg me-1"></i> Crear historial
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                No se encontraron mascotas con esos criterios.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $mascotas->links() }}
        </div>

    </div>
</div>
@endsection
