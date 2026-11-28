<?php

namespace App\Http\Controllers;

use App\Models\AdoptionApplication;
use App\Models\Pet;

class ListadoController extends Controller
{
    // Listados con DataTables: mascotas y solicitudes de adopción
    public function index()
    {
        $mascotas = Pet::orderBy('name')->get();

        $solicitudes = AdoptionApplication::with(['user', 'pet'])
            ->latest()
            ->get();

        return view('listados.index', compact('mascotas', 'solicitudes'));
    }
}
