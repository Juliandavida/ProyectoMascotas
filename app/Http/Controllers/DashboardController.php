<?php

namespace App\Http\Controllers;

use App\Models\AdoptionApplication;
use App\Models\AdoptionCertificate;
use App\Models\ClinicalHistory;
use App\Models\Pet;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Panel del adoptante: solo sus propios datos
        if ($user->role === 'adopter') {
            $mias = AdoptionApplication::where('user_id', $user->id)
                ->selectRaw('status, COUNT(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status');

            return view('dashboard', [
                'misSolicitudes' => [
                    'pending'  => $mias['pending']  ?? 0,
                    'approved' => $mias['approved'] ?? 0,
                    'adopted'  => $mias['adopted']  ?? 0,
                    'rejected' => $mias['rejected'] ?? 0,
                ],
                'disponibles' => Pet::where('status', 'available')->count(),
            ]);
        }

        // Panel de administración / personal
        $mascotas = Pet::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $solicitudes = AdoptionApplication::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalMascotas = (int) $mascotas->sum();

        $stats = [
            'mascotas' => [
                'total'     => $totalMascotas,
                'available' => $mascotas['available'] ?? 0,
                'reserved'  => $mascotas['reserved']  ?? 0,
                'adopted'   => $mascotas['adopted']   ?? 0,
            ],
            'solicitudes' => [
                'total'    => (int) $solicitudes->sum(),
                'pending'  => $solicitudes['pending']  ?? 0,
                'approved' => $solicitudes['approved'] ?? 0,
                'adopted'  => $solicitudes['adopted']  ?? 0,
                'rejected' => $solicitudes['rejected'] ?? 0,
            ],
            'certificados'  => AdoptionCertificate::count(),
            'sinHistorial'  => max($totalMascotas - ClinicalHistory::count(), 0),
        ];

        // Solo el administrador ve el resumen de usuarios
        $usuarios = null;

        if ($user->role === 'admin') {
            $porRol = User::selectRaw('role, COUNT(*) as total')
                ->groupBy('role')
                ->pluck('total', 'role');

            $usuarios = [
                'total'   => (int) $porRol->sum(),
                'admin'   => $porRol['admin']   ?? 0,
                'staff'   => $porRol['staff']   ?? 0,
                'adopter' => $porRol['adopter'] ?? 0,
            ];
        }

        $recientes = AdoptionApplication::with(['user', 'pet'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'usuarios', 'recientes'));
    }
}
