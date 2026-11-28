
@extends('layouts.app')

@section('title', 'Editar usuario')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h2 class="fw-bold">Editar usuario</h2>
        <p class="text-muted mb-0">
            Modifica la información y los permisos de esta cuenta.
        </p>
    </div>

    <div class="content-card p-4">

        <form action="{{ route('usuarios.update', $usuario) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nombre completo</label>
                <input
                    type="text"
                    name="name"
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name', $usuario->name) }}"
                    required>

                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Correo electrónico</label>
                <input
                    type="email"
                    name="email"
                    class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email', $usuario->email) }}"
                    required>

                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Rol del usuario</label>

                <select
                    name="role"
                    class="form-select @error('role') is-invalid @enderror"
                    required>

                    <option value="adopter"
                        {{ old('role', $usuario->role) === 'adopter' ? 'selected' : '' }}>
                        Adoptante
                    </option>

                    <option value="staff"
                        {{ old('role', $usuario->role) === 'staff' ? 'selected' : '' }}>
                        Personal del refugio
                    </option>

                    <option value="admin"
                        {{ old('role', $usuario->role) === 'admin' ? 'selected' : '' }}>
                        Administrador
                    </option>
                </select>

                @error('role')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror

                @if($usuario->id === auth()->id())
                    <small class="text-muted">
                        No puedes cambiar tu propio rol.
                    </small>
                @endif
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>
                    Guardar cambios
                </button>

                <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">
                    Cancelar
                </a>
            </div>

        </form>

    </div>
</div>
@endsection
