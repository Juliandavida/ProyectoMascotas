<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pet;
use Illuminate\Http\Request;

class PetApiController extends Controller
{
    // GET /api/mascotas?especie=Perro&buscar=luna
    public function index(Request $request)
    {
        $query = Pet::with('photos')->where('status', 'available');

        if ($request->filled('especie')) {
            $query->where('species', $request->query('especie'));
        }

        if ($request->filled('buscar')) {
            $query->where('name', 'like', '%' . $request->query('buscar') . '%');
        }

        $mascotas = $query->orderBy('name')->get();

        return response()->json([
            'total' => $mascotas->count(),
            'data'  => $mascotas->map(fn (Pet $m) => $this->formato($m))->values(),
        ]);
    }

    // GET /api/mascotas/{id}
    public function show(int $id)
    {
        $mascota = Pet::with('photos')->where('status', 'available')->find($id);

        if (!$mascota) {
            return response()->json(['message' => 'Mascota no encontrada.'], 404);
        }

        return response()->json(['data' => $this->formato($mascota)]);
    }

    // GET /api/estadisticas
    public function estadisticas()
    {
        $porEstado = Pet::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return response()->json([
            'mascotas' => [
                'total'      => (int) $porEstado->sum(),
                'disponible' => (int) ($porEstado['available'] ?? 0),
                'reservada'  => (int) ($porEstado['reserved'] ?? 0),
                'adoptada'   => (int) ($porEstado['adopted'] ?? 0),
            ],
        ]);
    }

    private function formato(Pet $m): array
    {
        $fotos = collect([$m->photo_path])
            ->merge($m->photos->pluck('path'))
            ->filter()
            ->unique()
            ->map(fn ($ruta) => asset('storage/' . $ruta))
            ->values();

        return [
            'id'          => $m->id,
            'nombre'      => $m->name,
            'especie'     => $m->species,
            'raza'        => $m->breed,
            'sexo'        => $m->sex,
            'tamano'      => $m->size,
            'nacimiento'  => $m->birth_date?->toDateString(),
            'descripcion' => $m->description,
            'foto'        => $fotos->first(),
            'fotos'       => $fotos,
        ];
    }
}
