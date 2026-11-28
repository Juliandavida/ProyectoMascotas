@extends('layouts.app')

@section('title', 'Solicitudes de adopción')

@section('content')
<div class="container-fluid">
    <h2 class="fw-bold mb-4">Solicitudes de adopción</h2>

    <div class="content-card p-4">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Adoptante</th>
                        <th>Mascota</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($solicitudes as $solicitud)
                        <tr>
                            <td>{{ $solicitud->user->name }}</td>
                            <td>{{ $solicitud->pet->name }}</td>
                            <td>{{ $solicitud->created_at->format('d/m/Y') }}</td>
                            <td>{{ ucfirst($solicitud->status) }}</td>
                            <td>
                                <a href="{{ route('adopciones.show', $solicitud) }}"
                                   class="btn btn-sm btn-primary">
                                    Revisar
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                No hay solicitudes registradas.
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
