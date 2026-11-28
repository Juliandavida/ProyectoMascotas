@extends('layouts.app')

@section('title', 'Listados')

@push('styles')
<link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
@endpush

@section('content')
@php
    $estadosMascota = ['available' => 'Disponible', 'reserved' => 'Reservada', 'adopted' => 'Adoptada'];
    $estadosSolicitud = ['pending' => 'Pendiente', 'approved' => 'Aprobada', 'adopted' => 'Adoptada', 'rejected' => 'Rechazada', 'cancelled' => 'Cancelada'];
@endphp

<div class="page-intro d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
    <div>
        <span class="eyebrow">Consulta</span>
        <h1 class="mt-2">Listados</h1>
        <p>Busca, ordena y filtra los registros de mascotas y solicitudes de adopción.</p>
    </div>
    <a href="{{ route('informes.mascotas') }}" class="btn btn-primary">
        <i class="bi bi-file-earmark-pdf me-1"></i> Descargar informe PDF
    </a>
</div>

{{-- ===================== MASCOTAS ===================== --}}
<div class="content-card mb-4">
    <h5 class="fw-bold mb-3"><i class="bi bi-heart me-1"></i> Mascotas</h5>
    <div class="table-responsive">
        <table id="tablaMascotas" class="table table-hover align-middle w-100">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Especie</th>
                    <th>Raza</th>
                    <th>Sexo</th>
                    <th>Tamaño</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach($mascotas as $m)
                    <tr>
                        <td class="fw-semibold">{{ $m->name }}</td>
                        <td>{{ $m->species }}</td>
                        <td>{{ $m->breed ?? '—' }}</td>
                        <td>{{ $m->sex }}</td>
                        <td>{{ $m->size ?? '—' }}</td>
                        <td>{{ $estadosMascota[$m->status] ?? $m->status }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- ===================== SOLICITUDES ===================== --}}
<div class="content-card">
    <h5 class="fw-bold mb-3"><i class="bi bi-clipboard-check me-1"></i> Solicitudes de adopción</h5>
    <div class="table-responsive">
        <table id="tablaSolicitudes" class="table table-hover align-middle w-100">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Adoptante</th>
                    <th>Mascota</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($solicitudes as $s)
                    <tr>
                        <td>{{ $s->id }}</td>
                        <td>{{ $s->user->name ?? '—' }}</td>
                        <td>{{ $s->pet->name ?? '—' }}</td>
                        <td>{{ $estadosSolicitud[$s->status] ?? $s->status }}</td>
                        <td data-order="{{ $s->created_at->timestamp }}">{{ $s->created_at->format('d/m/Y') }}</td>
                        <td class="text-end">
                            <a href="{{ route('adopciones.show', $s) }}" class="btn btn-outline-secondary btn-sm">Ver</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script>
    const idioma = { url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/es-ES.json' };

    $('#tablaMascotas').DataTable({ language: idioma, pageLength: 10 });
    $('#tablaSolicitudes').DataTable({
        language: idioma,
        pageLength: 10,
        order: [[0, 'desc']],
        columnDefs: [{ orderable: false, targets: -1 }]
    });
</script>
@endpush
