@extends('layouts.app')

@section('title', 'Revisar solicitud')

@section('content')
<div class="container-fluid">

    <h2 class="fw-bold mb-4">Revisar solicitud de adopción</h2>

    @php
        $vivienda = [
            'house'     => 'Casa',
            'apartment' => 'Apartamento',
            'other'     => 'Otro',
        ];
    @endphp

    <div class="content-card p-4">

        <p><strong>Adoptante:</strong> {{ $solicitud->user->name }}</p>
        <p><strong>Correo:</strong> {{ $solicitud->user->email }}</p>
        <p><strong>Mascota:</strong> {{ $solicitud->pet->name }}</p>
        <p><strong>Vivienda:</strong> {{ $vivienda[$solicitud->housing_type] ?? 'No especificada' }}</p>

        <p>
            <strong>¿Tiene otras mascotas?:</strong>
            {{ $solicitud->has_other_pets ? 'Sí' : 'No' }}
        </p>

        <p><strong>Experiencia:</strong> {{ $solicitud->experience }}</p>

        <p>
            <strong>Motivo de adopción:</strong>
            {{ $solicitud->message ?: 'No especificado' }}
        </p>

        <p>
            <strong>Estado:</strong>

            @if($solicitud->status === 'pending')
                <span class="badge bg-warning text-dark">Pendiente</span>
            @elseif($solicitud->status === 'approved')
                <span class="badge bg-success">Aprobada</span>
            @elseif($solicitud->status === 'rejected')
                <span class="badge bg-danger">Rechazada</span>
            @elseif($solicitud->status === 'adopted')
                <span class="badge bg-primary">Adoptada</span>
            @endif
        </p>

        @if($solicitud->status !== 'pending' && $solicitud->observations)
            <p>
                <strong>Observaciones del refugio:</strong>
                {{ $solicitud->observations }}
            </p>
        @endif

        <hr>

        {{-- Aprobar o rechazar --}}
        @if($solicitud->status === 'pending')

            <form action="{{ route('adopciones.update', $solicitud) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">
                        Observaciones para el adoptante (opcional)
                    </label>
                    <textarea name="observations"
                              class="form-control"
                              rows="3"
                              maxlength="1000"
                              placeholder="Ej: motivo del rechazo o indicaciones para la entrega">{{ old('observations') }}</textarea>
                </div>

                <button name="status"
                        value="approved"
                        class="btn btn-success">
                    <i class="bi bi-check-circle me-2"></i>
                    Aprobar solicitud
                </button>

                <button name="status"
                        value="rejected"
                        class="btn btn-danger"
                        onclick="return confirm('¿Estás seguro de rechazar esta solicitud?')">
                    <i class="bi bi-x-circle me-2"></i>
                    Rechazar solicitud
                </button>

            </form>

        @endif

        {{-- Confirmar entrega o cancelar la aprobación --}}
        @if($solicitud->status === 'approved')

            <div class="d-flex flex-wrap gap-2">

                <form action="{{ route('adopciones.complete', $solicitud) }}"
                      method="POST"
                      onsubmit="return confirm('¿Confirmas que la mascota fue entregada al adoptante? Se generará su certificado.')">

                    @csrf

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle me-2"></i>
                        Confirmar entrega y generar certificado
                    </button>

                </form>

                <form action="{{ route('adopciones.cancel', $solicitud) }}"
                      method="POST"
                      onsubmit="return confirm('¿Cancelar la aprobación? La mascota volverá a estar disponible y la solicitud quedará rechazada.')">

                    @csrf

                    <button type="submit" class="btn btn-outline-danger">
                        <i class="bi bi-slash-circle me-2"></i>
                        Cancelar aprobación
                    </button>

                </form>

            </div>

        @endif

        {{-- Consultar certificado --}}
        @if($solicitud->status === 'adopted' && $solicitud->certificate)

            <a href="{{ route('adopciones.certificate', $solicitud) }}"
               class="btn btn-primary">
                <i class="bi bi-file-earmark-check me-2"></i>
                Ver certificado
            </a>

        @endif

        <div>
            <a href="{{ route('adopciones.index') }}"
               class="btn btn-secondary mt-3">
                Volver
            </a>
        </div>

    </div>
</div>
@endsection
