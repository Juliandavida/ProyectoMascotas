<?php

namespace App\Http\Controllers;

use App\Models\AdoptionApplication;
use App\Models\AdoptionCertificate;
use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdoptionApplicationController extends Controller
{
    /**
     * Estados que cuentan como "solicitud activa" de un adoptante para una mascota.
     * Una solicitud rechazada NO cuenta: el adoptante puede volver a intentarlo.
     */
    private const ESTADOS_ACTIVOS = ['pending', 'approved', 'adopted'];

    // Formulario para solicitar una adopción
    public function create(Pet $mascota)
    {
        abort_unless($mascota->status === 'available', 404);

        if ($this->tieneSolicitudActiva(auth()->id(), $mascota->id)) {
            return redirect()
                ->route('mis-adopciones')
                ->with('error', 'Ya tienes una solicitud activa para ' . $mascota->name . '.');
        }

        return view('adoptions.create', compact('mascota'));
    }

    // Guardar solicitud
    public function store(Request $request, Pet $mascota)
    {
        $validated = $request->validate([
            'message'        => 'nullable|string|max:3000',
            'housing_type'   => 'required|in:house,apartment,other',
            'has_other_pets' => 'nullable|boolean',
            'experience'     => 'required|string|min:10|max:2000',
        ], [
            'housing_type.required' => 'Selecciona el tipo de vivienda.',
            'housing_type.in'       => 'El tipo de vivienda seleccionado no es válido.',
            'experience.required'   => 'Cuéntanos tu experiencia con animales.',
            'experience.min'        => 'Describe tu experiencia con al menos 10 caracteres.',
            'experience.max'        => 'La experiencia no puede superar los 2000 caracteres.',
            'message.max'           => 'El motivo no puede superar los 3000 caracteres.',
        ]);

        $userId = auth()->id();

        // Todo dentro de una transacción con la mascota bloqueada: así un doble clic
        // o dos envíos simultáneos no pueden crear solicitudes duplicadas.
        $resultado = DB::transaction(function () use ($mascota, $validated, $request, $userId) {

            $pet = Pet::whereKey($mascota->id)->lockForUpdate()->first();

            if (!$pet || $pet->status !== 'available') {
                return 'no_disponible';
            }

            if ($this->tieneSolicitudActiva($userId, $pet->id)) {
                return 'duplicada';
            }

            AdoptionApplication::create([
                'user_id'        => $userId,
                'pet_id'         => $pet->id,
                'housing_type'   => $validated['housing_type'],
                'has_other_pets' => $request->boolean('has_other_pets'),
                'experience'     => $validated['experience'],
                'message'        => $validated['message'] ?? null,
            ]);

            return 'ok';
        });

        if ($resultado === 'no_disponible') {
            return redirect()
                ->route('catalog.index')
                ->with('error', 'Esta mascota ya no está disponible para adopción.');
        }

        if ($resultado === 'duplicada') {
            return redirect()
                ->route('mis-adopciones')
                ->with('error', 'Ya tienes una solicitud activa para esta mascota.');
        }

        return redirect()
            ->route('mis-adopciones')
            ->with('success', 'Tu solicitud de adopción fue enviada correctamente.');
    }

    // Solicitudes del usuario
    public function mine()
    {
        $solicitudes = AdoptionApplication::with(['pet', 'certificate'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('adoptions.mine', compact('solicitudes'));
    }

    // Todas las solicitudes para administración (con búsqueda y filtro por estado)
    public function index(Request $request)
    {
        $consulta = AdoptionApplication::with(['user', 'pet']);

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;

            $consulta->where(function ($query) use ($buscar) {
                $query->whereHas('user', function ($q) use ($buscar) {
                        $q->where('name', 'like', "%{$buscar}%")
                          ->orWhere('email', 'like', "%{$buscar}%");
                    })
                    ->orWhereHas('pet', function ($q) use ($buscar) {
                        $q->where('name', 'like', "%{$buscar}%");
                    });
            });
        }

        if (in_array($request->estado, ['pending', 'approved', 'adopted', 'rejected'], true)) {
            $consulta->where('status', $request->estado);
        }

        $solicitudes = $consulta->latest()
            ->paginate(10)
            ->withQueryString();

        return view('adoptions.index', compact('solicitudes'));
    }

    // Detalle de una solicitud
    public function show(AdoptionApplication $solicitud)
    {
        $solicitud->load(['user', 'pet', 'certificate']);

        return view('adoptions.show', compact('solicitud'));
    }

    // Aprobar o rechazar
    public function update(Request $request, AdoptionApplication $solicitud)
    {
        $validated = $request->validate([
            'status'       => 'required|in:approved,rejected',
            'observations' => 'nullable|string|max:1000',
        ], [
            'status.required'  => 'Selecciona una acción válida.',
            'status.in'        => 'La acción seleccionada no es válida.',
            'observations.max' => 'Las observaciones no pueden superar los 1000 caracteres.',
        ]);

        $resultado = DB::transaction(function () use ($solicitud, $validated) {

            // Se vuelve a leer la solicitud ya bloqueada, para que dos administradores
            // no puedan revisarla al mismo tiempo.
            $app = AdoptionApplication::whereKey($solicitud->id)->lockForUpdate()->first();

            if (!$app || $app->status !== 'pending') {
                return ['error', 'Esta solicitud ya fue revisada.'];
            }

            $mensaje = 'La solicitud fue rechazada.';

            if ($validated['status'] === 'approved') {

                $pet = Pet::whereKey($app->pet_id)->lockForUpdate()->first();

                if (!$pet || $pet->status !== 'available') {
                    return ['error', 'Esta mascota ya no está disponible.'];
                }

                $pet->update(['status' => 'reserved']);

                // Las demás solicitudes pendientes por la misma mascota ya no pueden aprobarse.
                $rechazadas = AdoptionApplication::where('pet_id', $pet->id)
                    ->where('id', '!=', $app->id)
                    ->where('status', 'pending')
                    ->update([
                        'status'       => 'rejected',
                        'reviewed_at'  => now(),
                        'observations' => 'Rechazada automáticamente: la mascota fue reservada para otro solicitante.',
                    ]);

                $mensaje = 'La solicitud fue aprobada y la mascota quedó reservada.';

                if ($rechazadas > 0) {
                    $mensaje .= " Se rechazaron automáticamente {$rechazadas} solicitud(es) pendiente(s) de la misma mascota.";
                }
            }

            $app->update([
                'status'       => $validated['status'],
                'reviewed_at'  => now(),
                'observations' => $validated['observations'] ?? null,
            ]);

            return ['success', $mensaje];
        });

        [$tipo, $mensaje] = $resultado;

        if ($tipo === 'error') {
            return redirect()->route('adopciones.show', $solicitud)->with('error', $mensaje);
        }

        return redirect()->route('adopciones.index')->with('success', $mensaje);
    }

    // Cancelar una aprobación (la entrega no se concretó): libera la mascota
    public function cancel(AdoptionApplication $solicitud)
    {
        $resultado = DB::transaction(function () use ($solicitud) {

            $app = AdoptionApplication::whereKey($solicitud->id)->lockForUpdate()->first();

            if (!$app || $app->status !== 'approved') {
                return ['error', 'Solo puedes cancelar solicitudes aprobadas que no han sido entregadas.'];
            }

            $pet = Pet::whereKey($app->pet_id)->lockForUpdate()->first();

            if ($pet && $pet->status === 'reserved') {
                $pet->update(['status' => 'available']);
            }

            $app->update([
                'status'       => 'rejected',
                'reviewed_at'  => now(),
                'observations' => 'La aprobación fue cancelada por el refugio antes de la entrega.',
            ]);

            return ['success', 'La aprobación fue cancelada y la mascota volvió a estar disponible.'];
        });

        [$tipo, $mensaje] = $resultado;

        if ($tipo === 'error') {
            return redirect()->route('adopciones.show', $solicitud)->with('error', $mensaje);
        }

        return redirect()->route('adopciones.index')->with('success', $mensaje);
    }

    // Confirmar entrega de la mascota y generar certificado
    public function complete(AdoptionApplication $solicitud)
    {
        $resultado = DB::transaction(function () use ($solicitud) {

            $app = AdoptionApplication::whereKey($solicitud->id)->lockForUpdate()->first();

            if (!$app || $app->status !== 'approved') {
                return ['error', 'Solo puedes confirmar la entrega de solicitudes aprobadas.'];
            }

            $pet = Pet::whereKey($app->pet_id)->lockForUpdate()->first();

            if (!$pet || $pet->status !== 'reserved') {
                return ['error', 'La mascota no se encuentra reservada.'];
            }

            $pet->update(['status' => 'adopted']);
            $app->update(['status' => 'adopted']);

            $yaTieneCertificado = AdoptionCertificate::where('adoption_application_id', $app->id)->exists();

            if (!$yaTieneCertificado) {

                do {
                    $codigo = 'ADP-' . now()->format('Y') . '-' . Str::upper(Str::random(8));
                } while (AdoptionCertificate::where('certificate_code', $codigo)->exists());

                AdoptionCertificate::create([
                    'adoption_application_id' => $app->id,
                    'certificate_code'        => $codigo,
                    'issued_at'               => now()->toDateString(),
                ]);
            }

            return ['success', 'Entrega confirmada y certificado generado correctamente.'];
        });

        [$tipo, $mensaje] = $resultado;

        if ($tipo === 'error') {
            return redirect()->route('adopciones.show', $solicitud)->with('error', $mensaje);
        }

        return redirect()
            ->route('adopciones.certificate', $solicitud)
            ->with('success', $mensaje);
    }

    // Listado de certificados (admin / staff)
    public function certificates(Request $request)
    {
        $consulta = AdoptionApplication::with(['user', 'pet', 'certificate'])
            ->whereHas('certificate');

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;

            $consulta->where(function ($query) use ($buscar) {
                $query->whereHas('certificate', function ($q) use ($buscar) {
                        $q->where('certificate_code', 'like', "%{$buscar}%");
                    })
                    ->orWhereHas('user', function ($q) use ($buscar) {
                        $q->where('name', 'like', "%{$buscar}%");
                    })
                    ->orWhereHas('pet', function ($q) use ($buscar) {
                        $q->where('name', 'like', "%{$buscar}%");
                    });
            });
        }

        $solicitudes = $consulta->latest()
            ->paginate(10)
            ->withQueryString();

        return view('adoptions.certificates', compact('solicitudes'));
    }

    // Consultar certificado (admin / staff)
    public function certificate(AdoptionApplication $solicitud)
    {
        $solicitud->load(['user', 'pet', 'certificate']);

        abort_unless($solicitud->certificate, 404);

        return view('adoptions.certificate', compact('solicitud'));
    }

    // Consultar certificado desde la cuenta del adoptante
    public function myCertificate(AdoptionApplication $solicitud)
    {
        abort_unless($solicitud->user_id === auth()->id(), 403);

        $solicitud->load(['user', 'pet', 'certificate']);

        abort_unless($solicitud->certificate, 404);

        return view('adoptions.certificate', compact('solicitud'));
    }

    // ¿El usuario ya tiene una solicitud pendiente, aprobada o adoptada para esta mascota?
    private function tieneSolicitudActiva(int $userId, int $petId): bool
    {
        return AdoptionApplication::where('user_id', $userId)
            ->where('pet_id', $petId)
            ->whereIn('status', self::ESTADOS_ACTIVOS)
            ->exists();
    }
}
