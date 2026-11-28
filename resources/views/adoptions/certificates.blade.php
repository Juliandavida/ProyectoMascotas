@extends('layouts.app')

@section('title', 'Certificados')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h2 class="fw-bold">Certificados de adopción</h2>
        <p class="text-muted mb-0">
            Consulta los certificados emitidos por el refugio.
        </p>
    </div>

    <div class="content-card p-4">

        <form method="GET" action="{{ route('certificados.index') }}" class="row g-3 mb-4">
            <div class="col-md-8">
                <label class="form-label">Buscar certificado</label>
                <input
                    type="text"
                    name="buscar"
                    class="form-control"
                    placeholder="Código, adoptante o mascota"
                    value="{{ request('buscar') }}">
            </div>

            <div class="col-md-4 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search me-1"></i> Buscar
                </button>

                <a href="{{ route('certificados.index') }}" class="btn btn-outline-secondary">
                    Limpiar
                </a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Adoptante</th>
                        <th>Mascota</th>
                        <th>Fecha de emisión</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($solicitudes as $solicitud)
                        <tr>
                            <td class="fw-semibold">
                                {{ $solicitud->certificate->certificate_code }}
                            </td>

                            <td>{{ $solicitud->user->name }}</td>

                            <td>{{ $solicitud->pet->name }}</td>

                            <td>
                                {{ \Illuminate\Support\Carbon::parse($solicitud->certificate->issued_at)->format('d/m/Y') }}
                            </td>

                            <td>
                                <a href="{{ route('adopciones.certificate', $solicitud) }}?origen=certificados"
                                        class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-file-earmark-check me-1"></i>
                                    Ver certificado
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                No se encontraron certificados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $solicitudes->links() }}
        </div>

    </div>
</div>
@endsection