@extends('layouts.app')
@section('title', 'Panel principal')
@section('content')
<div class="page-intro d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3"><div><span class="eyebrow">{{ now()->format('d/m/Y') }}</span><h1 class="mt-2">¡Hola, {{ auth()->user()->name }}!</h1><p>{{ auth()->user()->role === 'adopter' ? 'Este es tu espacio para seguir tu camino hacia una adopción.' : 'Aquí tienes una vista general de la actividad del refugio.' }}</p></div>@if(auth()->user()->role === 'adopter')<a href="{{ route('catalog.index') }}" class="btn btn-primary"><i class="bi bi-search-heart me-1"></i> Explorar mascotas</a>@elseif(in_array(auth()->user()->role, ['admin','staff']))<a href="{{ route('mascotas.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Registrar mascota</a>@endif</div>
@if(auth()->user()->role === 'adopter')
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3"><div class="content-card h-100"><div class="d-flex justify-content-between"><span class="text-muted small fw-semibold">Mascotas disponibles</span><span class="feature-icon mb-0"><i class="bi bi-heart"></i></span></div><div class="display-5 fw-bold mt-3">{{ $disponibles }}</div><div class="small text-muted">Esperando una familia</div></div></div>
        <div class="col-sm-6 col-xl-3"><div class="content-card h-100"><div class="d-flex justify-content-between"><span class="text-muted small fw-semibold">Solicitudes pendientes</span><span class="feature-icon mb-0"><i class="bi bi-hourglass-split"></i></span></div><div class="display-5 fw-bold mt-3">{{ $misSolicitudes['pending'] }}</div><div class="small text-muted">En revisión por el equipo</div></div></div>
        <div class="col-sm-6 col-xl-3"><div class="content-card h-100"><div class="d-flex justify-content-between"><span class="text-muted small fw-semibold">Aprobadas</span><span class="feature-icon mb-0"><i class="bi bi-check2-circle"></i></span></div><div class="display-5 fw-bold mt-3">{{ $misSolicitudes['approved'] }}</div><div class="small text-muted">Listas para continuar</div></div></div>
        <div class="col-sm-6 col-xl-3"><div class="content-card h-100"><div class="d-flex justify-content-between"><span class="text-muted small fw-semibold">Adopciones realizadas</span><span class="feature-icon mb-0"><i class="bi bi-house-heart"></i></span></div><div class="display-5 fw-bold mt-3">{{ $misSolicitudes['adopted'] }}</div><div class="small text-muted">Nuevas historias en casa</div></div></div>
    </div>
    <div class="content-card"><div class="d-flex align-items-center gap-3"><span class="feature-icon mb-0"><i class="bi bi-info-circle"></i></span><div><h5 class="fw-bold mb-1">Tu próximo paso</h5><p class="text-muted mb-0">Explora el catálogo, conoce las historias de las mascotas y envía una solicitud cuando encuentres a tu compañero ideal.</p></div></div><a href="{{ route('mis-adopciones') }}" class="btn btn-outline-primary mt-4">Consultar mis solicitudes <i class="bi bi-arrow-right ms-1"></i></a></div>
@else
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3"><div class="content-card h-100"><div class="d-flex justify-content-between"><span class="text-muted small fw-semibold">Total de mascotas</span><span class="feature-icon mb-0"><i class="bi bi-heart"></i></span></div><div class="display-5 fw-bold mt-3">{{ $stats['mascotas']['total'] }}</div><div class="small text-muted">{{ $stats['mascotas']['available'] }} disponibles · {{ $stats['mascotas']['adopted'] }} adoptadas</div></div></div>
        <div class="col-sm-6 col-xl-3"><div class="content-card h-100"><div class="d-flex justify-content-between"><span class="text-muted small fw-semibold">Solicitudes</span><span class="feature-icon mb-0"><i class="bi bi-clipboard-check"></i></span></div><div class="display-5 fw-bold mt-3">{{ $stats['solicitudes']['total'] }}</div><div class="small text-muted">{{ $stats['solicitudes']['pending'] }} pendientes de revisión</div></div></div>
        <div class="col-sm-6 col-xl-3"><div class="content-card h-100"><div class="d-flex justify-content-between"><span class="text-muted small fw-semibold">Certificados</span><span class="feature-icon mb-0"><i class="bi bi-award"></i></span></div><div class="display-5 fw-bold mt-3">{{ $stats['certificados'] }}</div><div class="small text-muted">Adopciones certificadas</div></div></div>
        <div class="col-sm-6 col-xl-3"><div class="content-card h-100"><div class="d-flex justify-content-between"><span class="text-muted small fw-semibold">Sin historial clínico</span><span class="feature-icon mb-0"><i class="bi bi-clipboard2-pulse"></i></span></div><div class="display-5 fw-bold mt-3">{{ $stats['sinHistorial'] }}</div><div class="small text-muted">Registros por completar</div></div></div>
    </div>
    <div class="row g-3 mb-4">
        <div class="col-lg-5"><div class="content-card h-100"><h5 class="fw-bold mb-3">Mascotas por estado</h5><div style="position:relative;height:260px"><canvas id="graficoMascotas"></canvas></div></div></div>
        <div class="col-lg-7"><div class="content-card h-100"><h5 class="fw-bold mb-3">Solicitudes por estado</h5><div style="position:relative;height:260px"><canvas id="graficoSolicitudes"></canvas></div></div></div>
    </div>
    @if($usuarios)<div class="content-card mb-4"><div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3"><div><h5 class="fw-bold mb-1">Comunidad del refugio</h5><p class="text-muted small mb-0">Resumen de cuentas registradas por rol.</p></div><a href="{{ route('usuarios.index') }}" class="btn btn-outline-primary btn-sm">Administrar usuarios</a></div><div class="row g-3"><div class="col-6 col-lg-3"><div class="p-3 rounded-3" style="background:#f3f5ef"><div class="small text-muted">Total de cuentas</div><div class="fs-3 fw-bold">{{ $usuarios['total'] }}</div></div></div><div class="col-6 col-lg-3"><div class="p-3 rounded-3" style="background:#f3f5ef"><div class="small text-muted">Administradores</div><div class="fs-3 fw-bold">{{ $usuarios['admin'] }}</div></div></div><div class="col-6 col-lg-3"><div class="p-3 rounded-3" style="background:#f3f5ef"><div class="small text-muted">Personal</div><div class="fs-3 fw-bold">{{ $usuarios['staff'] }}</div></div></div><div class="col-6 col-lg-3"><div class="p-3 rounded-3" style="background:#f3f5ef"><div class="small text-muted">Adoptantes</div><div class="fs-3 fw-bold">{{ $usuarios['adopter'] }}</div></div></div></div></div>@endif
    <div class="content-card"><div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3"><div><h5 class="fw-bold mb-1">Solicitudes recientes</h5><p class="text-muted small mb-0">Últimos movimientos registrados en el refugio.</p></div><a href="{{ route('adopciones.index') }}" class="btn btn-outline-primary btn-sm">Ver solicitudes</a></div><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Adoptante</th><th>Mascota</th><th>Fecha</th><th>Estado</th><th></th></tr></thead><tbody>@forelse($recientes as $solicitud)<tr><td class="fw-semibold">{{ $solicitud->user->name ?? 'Usuario' }}</td><td>{{ $solicitud->pet->name ?? 'Mascota' }}</td><td>{{ $solicitud->created_at?->format('d/m/Y') }}</td><td>@php($estado = ['pending'=>'Pendiente','approved'=>'Aprobada','adopted'=>'Adoptada','rejected'=>'Rechazada','cancelled'=>'Cancelada'])<span class="badge {{ $solicitud->status === 'approved' || $solicitud->status === 'adopted' ? 'bg-success' : ($solicitud->status === 'pending' ? 'bg-warning' : 'bg-secondary') }}">{{ $estado[$solicitud->status] ?? ucfirst($solicitud->status) }}</span></td><td class="text-end"><a href="{{ route('adopciones.show', $solicitud) }}" class="btn btn-sm btn-outline-primary">Revisar</a></td></tr>@empty<tr><td colspan="5" class="text-center text-muted py-4">Todavía no hay solicitudes registradas.</td></tr>@endforelse</tbody></table></div></div>
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    new Chart(document.getElementById('graficoMascotas'), {
        type: 'doughnut',
        data: {
            labels: ['Disponibles', 'Reservadas', 'Adoptadas'],
            datasets: [{
                data: {!! json_encode([(int) $stats['mascotas']['available'], (int) $stats['mascotas']['reserved'], (int) $stats['mascotas']['adopted']]) !!},
                backgroundColor: ['#588157', '#a3b18a', '#344e41']
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
    });

    new Chart(document.getElementById('graficoSolicitudes'), {
        type: 'bar',
        data: {
            labels: ['Pendientes', 'Aprobadas', 'Adoptadas', 'Rechazadas'],
            datasets: [{
                label: 'Solicitudes',
                data: {!! json_encode([(int) $stats['solicitudes']['pending'], (int) $stats['solicitudes']['approved'], (int) $stats['solicitudes']['adopted'], (int) $stats['solicitudes']['rejected']]) !!},
                backgroundColor: ['#a3b18a', '#588157', '#344e41', '#c9b79c'],
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });
</script>
@endpush
@endif
@include('partials.perro-aleatorio')
@endsection
