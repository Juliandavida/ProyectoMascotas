@extends('layouts.app')

@section('title', 'Mi perfil')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h2 class="fw-bold">Mi perfil</h2>
        <p class="text-muted mb-0">Consulta y actualiza tus datos personales.</p>
    </div>

    <div class="row g-4">

        {{-- Datos personales --}}
        <div class="col-lg-6">
            <div class="content-card h-100">
                <h5 class="fw-bold mb-3">Datos personales</h5>

                <form action="{{ route('perfil.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Nombre completo</label>
                        <input type="text"
                               name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $user->name) }}"
                               maxlength="255"
                               required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Correo electrónico</label>
                        <input type="email"
                               name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $user->email) }}"
                               maxlength="255"
                               required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Rol</label>
                        <input type="text" class="form-control" value="{{ $user->role_label }}" disabled>
                        <small class="text-muted">El rol solo lo puede cambiar un administrador.</small>
                    </div>

                    <div class="mb-3 text-muted small">
                        Cuenta creada el {{ $user->created_at?->format('d/m/Y') ?? 'fecha no disponible' }}
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Guardar cambios
                    </button>
                </form>
            </div>
        </div>

        {{-- Cambio de contraseña --}}
        <div class="col-lg-6">
            <div class="content-card h-100">
                <h5 class="fw-bold mb-3">Cambiar contraseña</h5>

                <form action="{{ route('perfil.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Contraseña actual</label>
                        <input type="password"
                               name="current_password"
                               class="form-control @error('current_password') is-invalid @enderror"
                               autocomplete="current-password"
                               required>
                        @error('current_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nueva contraseña</label>
                        <input type="password"
                               name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               autocomplete="new-password"
                               minlength="8"
                               required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Mínimo 8 caracteres.</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Confirmar nueva contraseña</label>
                        <input type="password"
                               name="password_confirmation"
                               class="form-control"
                               autocomplete="new-password"
                               minlength="8"
                               required>
                    </div>

                    <button type="submit" class="btn btn-outline-primary">
                        <i class="bi bi-key me-1"></i> Cambiar contraseña
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection
