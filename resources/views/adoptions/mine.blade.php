@extends('layouts.app')

@section('title', 'Mis adopciones')

@section('content')
<div class="container-fluid">
    <h2 class="fw-bold mb-4">Mis solicitudes de adopción</h2>

    <div class="content-card p-4">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Mascota</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($solicitudes as $solicitud)
                        <tr>
                            <td>{{ $solicitud->pet->name }}</td>
                            <td>{{ $solicitud->created_at->format('d/m/Y') }}</td>
                            <td>
                                @if($solicitud->status === 'pending')
                                    <span class="badge bg-warning text-dark">Pendiente</span>
                                @elseif($solicitud->status === 'approved')
                                    <span class="badge bg-success">Aprobada</span>
                                @elseif($solicitud->status === 'adopted')
                                    <span class="badge bg-primary">Adoptada</span>
                                @else
                                    <span class="badge bg-danger">Rechazada</span>
                                @endif

                                @if($solicitud->observations)
                                    <small class="d-block text-muted mt-1">
                                        {{ $solicitud->observations }}
                                    </small>
                                @endif

                                @if($solicitud->status === 'adopted' && $solicitud->certificate)
                                    <div>
                                        <a href="{{ route('mis-adopciones.certificate', $solicitud) }}"
                                           class="btn btn-sm btn-primary mt-2">
                                            <i class="bi bi-file-earmark-check me-1"></i>
                                            Ver certificado
                                        </a>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-4">
                                Todavía no has enviado solicitudes.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $solicitudes->links() }}
    </div>
</div>
@endsection