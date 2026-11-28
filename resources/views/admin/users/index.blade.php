
@extends('layouts.app')

@section('title', 'Administración de usuarios')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h2 class="fw-bold">Administración de usuarios</h2>
        <p class="text-muted mb-0">
            Consulta y administra las cuentas registradas en el refugio.
        </p>
    </div>

    <div class="content-card p-4">

        <form method="GET" action="{{ route('usuarios.index') }}" class="row g-3 mb-4">

            <div class="col-md-6">
                <label class="form-label">Buscar usuario</label>
                <input
                    type="text"
                    name="buscar"
                    class="form-control"
                    placeholder="Nombre o correo electrónico"
                    value="{{ request('buscar') }}">
            </div>

            <div class="col-md-3">
                <label class="form-label">Filtrar por rol</label>
                <select name="rol" class="form-select">
                    <option value="">Todos los roles</option>
                    <option value="admin" {{ request('rol') === 'admin' ? 'selected' : '' }}>
                        Administrador
                    </option>
                    <option value="staff" {{ request('rol') === 'staff' ? 'selected' : '' }}>
                        Personal
                    </option>
                    <option value="adopter" {{ request('rol') === 'adopter' ? 'selected' : '' }}>
                        Adoptante
                    </option>
                </select>
            </div>

            <div class="col-md-3 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search me-1"></i> Buscar
                </button>

                <a href="{{ route('usuarios.index') }}" class="btn btn-outline-secondary">
                    Limpiar
                </a>
            </div>

        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Correo electrónico</th>
                        <th>Rol</th>
                        <th>Registro</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($usuarios as $usuario)
                        <tr>
                            <td>{{ $usuario->id }}</td>

                            <td class="fw-semibold">
                                {{ $usuario->name }}

                                @if($usuario->id === auth()->id())
                                    <span class="badge bg-info text-dark">Tú</span>
                                @endif
                            </td>

                            <td>{{ $usuario->email }}</td>

                            <td>
                                @if($usuario->role === 'admin')
                                    <span class="badge bg-danger">Administrador</span>
                                @elseif($usuario->role === 'staff')
                                    <span class="badge bg-primary">Personal</span>
                                @else
                                    <span class="badge bg-success">Adoptante</span>
                                @endif
                            </td>

                            <td>
                                {{ $usuario->created_at?->format('d/m/Y') ?? 'No disponible' }}
                            </td>

                            <td>
                                <a href="{{ route('usuarios.edit', $usuario) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil-square me-1"></i>
                                    Editar
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                No se encontraron usuarios.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="mt-3">
            {{ $usuarios->links() }}
        </div>

    </div>
</div>
@endsection
