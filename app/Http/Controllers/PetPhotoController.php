<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\PetPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PetPhotoController extends Controller
{
    // Máximo de fotos adicionales por mascota (además de la portada)
    public const MAX_FOTOS = 10;

    // Subir una o varias fotos
    public function store(Request $request, Pet $mascota)
    {
        $request->validate([
            'photos'   => 'required|array|min:1|max:' . self::MAX_FOTOS,
            'photos.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'photos.required' => 'Selecciona al menos una fotografía.',
            'photos.array'    => 'Las fotografías enviadas no son válidas.',
            'photos.max'      => 'Puedes subir como máximo ' . self::MAX_FOTOS . ' fotografías a la vez.',
            'photos.*.image'  => 'Cada archivo debe ser una imagen.',
            'photos.*.mimes'  => 'Las imágenes deben ser JPG, PNG o WEBP.',
            'photos.*.max'    => 'Cada imagen puede pesar como máximo 5 MB.',
        ]);

        $archivos = $request->file('photos');

        $actuales = $mascota->photos()->count();

        if ($actuales + count($archivos) > self::MAX_FOTOS) {
            $disponibles = max(self::MAX_FOTOS - $actuales, 0);

            return back()->with(
                'error',
                'La galería permite máximo ' . self::MAX_FOTOS . ' fotografías adicionales. '
                . "Actualmente puedes agregar {$disponibles} más."
            );
        }

        foreach ($archivos as $archivo) {
            $ruta = $archivo->store('pets/gallery', 'public');

            // Si la mascota aún no tiene portada, la primera foto pasa a ser la portada.
            if (!$mascota->photo_path) {
                $mascota->update(['photo_path' => $ruta]);
                continue;
            }

            $mascota->photos()->create(['path' => $ruta]);
        }

        return back()->with('success', 'Fotografías agregadas correctamente.');
    }

    // Eliminar una foto de la galería
    public function destroy(Pet $mascota, PetPhoto $foto)
    {
        abort_unless($foto->pet_id === $mascota->id, 404);

        Storage::disk('public')->delete($foto->path);
        $foto->delete();

        return back()->with('success', 'La fotografía fue eliminada.');
    }

    // Convertir una foto de la galería en la portada (intercambia con la portada actual)
    public function cover(Pet $mascota, PetPhoto $foto)
    {
        abort_unless($foto->pet_id === $mascota->id, 404);

        DB::transaction(function () use ($mascota, $foto) {
            $portadaAnterior = $mascota->photo_path;

            $mascota->update(['photo_path' => $foto->path]);

            if ($portadaAnterior) {
                // La portada anterior ocupa el lugar de la foto elegida.
                $foto->update(['path' => $portadaAnterior]);
            } else {
                $foto->delete();
            }
        });

        return back()->with('success', 'La portada fue actualizada.');
    }
}
