<?php

namespace App\Http\Controllers;

use App\Models\AdoptionApplication;
use App\Models\Pet;
use Illuminate\Http\Request;

class PublicPetController extends Controller
{
    public function index(Request $request)
    {
        $query = Pet::where('status', 'available');

        if ($request->filled('species')) {
            $query->where('species', $request->species);
        }

        if ($request->filled('sex')) {
            $query->where('sex', $request->sex);
        }

        if ($request->filled('size')) {
            $query->where('size', $request->size);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $mascotas = $query->latest()->paginate(9)->withQueryString();

        return view('catalog.index', compact('mascotas'));
    }

    public function show(Pet $pet)
    {
        abort_unless($pet->status === 'available', 404);

        $pet->load('photos');

        // ¿El adoptante ya tiene una solicitud activa para esta mascota?
        $yaSolicito = false;

        if (auth()->check() && auth()->user()->role === 'adopter') {
            $yaSolicito = AdoptionApplication::where('user_id', auth()->id())
                ->where('pet_id', $pet->id)
                ->whereIn('status', ['pending', 'approved', 'adopted'])
                ->exists();
        }

        return view('catalog.show', compact('pet', 'yaSolicito'));
    }
}
