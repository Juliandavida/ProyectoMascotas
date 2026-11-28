<?php

namespace App\Http\Controllers;

use App\Models\ClinicalHistory;
use App\Models\Pet;
use Illuminate\Http\Request;

class ClinicalHistoryController extends Controller
{
    // Listado de mascotas con el estado de su historial clínico
    public function index(Request $request)
    {
        $consulta = Pet::with('clinicalHistory');

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;

            $consulta->where(function ($query) use ($buscar) {
                $query->where('name', 'like', "%{$buscar}%")
                    ->orWhere('species', 'like', "%{$buscar}%")
                    ->orWhere('breed', 'like', "%{$buscar}%");
            });
        }

        if ($request->estado === 'con') {
            $consulta->whereHas('clinicalHistory');
        } elseif ($request->estado === 'sin') {
            $consulta->whereDoesntHave('clinicalHistory');
        }

        $mascotas = $consulta->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $totalMascotas  = Pet::count();
        $conHistorial   = ClinicalHistory::count();
        $sinHistorial   = max($totalMascotas - $conHistorial, 0);

        return view('clinical-history.index', compact(
            'mascotas',
            'totalMascotas',
            'conHistorial',
            'sinHistorial'
        ));
    }

    public function show(Pet $mascota)
    {
        $historial = $mascota->clinicalHistory;

        if (!$historial) {
            return redirect()->route('historial.create', $mascota);
        }

        return view('clinical-history.show', compact('mascota', 'historial'));
    }

    public function create(Pet $mascota)
    {
        if ($mascota->clinicalHistory) {
            return redirect()->route('historial.edit', $mascota);
        }

        return view('clinical-history.create', compact('mascota'));
    }

    public function store(Request $request, Pet $mascota)
    {
        if ($mascota->clinicalHistory) {
            return redirect()->route('historial.show', $mascota);
        }

        $validated = $request->validate([
            'weight'             => 'nullable|numeric|min:0|max:9999.99',
            'allergies'          => 'nullable|string|max:2000',
            'medical_conditions' => 'nullable|string|max:2000',
            'vaccinations'       => 'nullable|string|max:2000',
            'sterilized'         => 'nullable|boolean',
            'observations'       => 'nullable|string|max:5000',
        ]);

        $validated['sterilized'] = $request->boolean('sterilized');

        $mascota->clinicalHistory()->create($validated);

        return redirect()
            ->route('historial.show', $mascota)
            ->with('success', 'Historial clínico registrado correctamente.');
    }

    public function edit(Pet $mascota)
    {
        $historial = $mascota->clinicalHistory;

        if (!$historial) {
            return redirect()->route('historial.create', $mascota);
        }

        return view('clinical-history.edit', compact('mascota', 'historial'));
    }

    public function update(Request $request, Pet $mascota)
    {
        $historial = $mascota->clinicalHistory;

        if (!$historial) {
            return redirect()->route('historial.create', $mascota);
        }

        $validated = $request->validate([
            'weight'             => 'nullable|numeric|min:0|max:9999.99',
            'allergies'          => 'nullable|string|max:2000',
            'medical_conditions' => 'nullable|string|max:2000',
            'vaccinations'       => 'nullable|string|max:2000',
            'sterilized'         => 'nullable|boolean',
            'observations'       => 'nullable|string|max:5000',
        ]);

        $validated['sterilized'] = $request->boolean('sterilized');

        $historial->update($validated);

        return redirect()
            ->route('historial.show', $mascota)
            ->with('success', 'Historial clínico actualizado correctamente.');
    }
}
