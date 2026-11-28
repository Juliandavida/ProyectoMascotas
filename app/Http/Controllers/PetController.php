<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PetController extends Controller
{
    public function index(Request $request)
    {
        $consulta = Pet::query();

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;

            $consulta->where(function ($query) use ($buscar) {
                $query->where('name', 'like', "%{$buscar}%")
                    ->orWhere('species', 'like', "%{$buscar}%")
                    ->orWhere('breed', 'like', "%{$buscar}%");
            });
        }

        if (in_array($request->estado, ['available', 'reserved', 'adopted'], true)) {
            $consulta->where('status', $request->estado);
        }

        $mascotas = $consulta->latest()
            ->paginate(9)
            ->withQueryString();

        return view('pets.index', compact('mascotas'));
    }

    public function create()
    {
        return view('pets.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->reglas());

        unset($validated['photo']);

        if ($request->hasFile('photo')) {
            $validated['photo_path'] = $request->file('photo')
                ->store('pets', 'public');
        }

        Pet::create($validated);

        return redirect()->route('mascotas.index')
            ->with('success', 'Mascota registrada correctamente.');
    }

    public function edit(Pet $mascota)
    {
        $estadoBloqueado = $this->tieneAdopcionEnCurso($mascota);

        $mascota->load('photos');

        return view('pets.edit', compact('mascota', 'estadoBloqueado'));
    }

    public function update(Request $request, Pet $mascota)
    {
        $validated = $request->validate($this->reglas());

        unset($validated['photo']);

        // Si la mascota tiene una adopción aprobada o completada, su estado lo gobierna
        // el proceso de adopción: se ignora cualquier cambio manual del estado.
        if ($this->tieneAdopcionEnCurso($mascota)) {
            $validated['status'] = $mascota->status;
        }

        if ($request->hasFile('photo')) {
            if ($mascota->photo_path) {
                Storage::disk('public')->delete($mascota->photo_path);
            }

            $validated['photo_path'] = $request->file('photo')
                ->store('pets', 'public');
        }

        $mascota->update($validated);

        return redirect()->route('mascotas.index')
            ->with('success', 'Mascota actualizada correctamente.');
    }

    public function destroy(Pet $mascota)
    {
        // Al borrar una mascota se borrarían en cascada sus solicitudes y certificados.
        // Si tiene solicitudes en proceso o adopciones registradas, no se permite.
        $tieneSolicitudes = $mascota->adoptionApplications()
            ->whereIn('status', ['pending', 'approved', 'adopted'])
            ->exists();

        if ($tieneSolicitudes) {
            return redirect()->route('mascotas.index')
                ->with('error', 'No puedes eliminar a ' . $mascota->name . ' porque tiene solicitudes de adopción pendientes, aprobadas o completadas.');
        }

        if ($mascota->photo_path) {
            Storage::disk('public')->delete($mascota->photo_path);
        }

        // Borra también los archivos de la galería (las filas se borran en cascada).
        foreach ($mascota->photos as $foto) {
            Storage::disk('public')->delete($foto->path);
        }

        $mascota->delete();

        return redirect()->route('mascotas.index')
            ->with('success', 'Mascota eliminada correctamente.');
    }

    // Reglas de validación compartidas por store y update
    private function reglas(): array
    {
        return [
            'name'        => 'required|string|max:255',
            'species'     => 'required|string|max:100',
            'breed'       => 'nullable|string|max:100',
            'sex'         => 'required|in:Macho,Hembra',
            'birth_date'  => 'nullable|date|before_or_equal:today',
            'size'        => 'nullable|in:Pequeño,Mediano,Grande',
            'description' => 'nullable|string|max:2000',
            'status'      => 'required|in:available,reserved,adopted',
            'photo'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ];
    }

    // ¿La mascota tiene una adopción aprobada (reservada) o ya entregada?
    private function tieneAdopcionEnCurso(Pet $mascota): bool
    {
        return $mascota->adoptionApplications()
            ->whereIn('status', ['approved', 'adopted'])
            ->exists();
    }
}
