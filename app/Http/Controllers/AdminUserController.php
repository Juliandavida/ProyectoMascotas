<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $consulta = User::query();

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;

            $consulta->where(function ($query) use ($buscar) {
                $query->where('name', 'like', "%{$buscar}%")
                    ->orWhere('email', 'like', "%{$buscar}%");
            });
        }

        if (in_array($request->rol, ['admin', 'staff', 'adopter'])) {
            $consulta->where('role', $request->rol);
        }

        $usuarios = $consulta->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('usuarios'));
    }

    public function edit(User $usuario)
    {
        return view('admin.users.edit', compact('usuario'));
    }

    public function update(Request $request, User $usuario)
    {
        $datos = $request->validate([
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($usuario->id),
            ],

            'role' => 'required|in:admin,staff,adopter',
        ]);

        // No permitir cambiar el propio rol.
        if (
            $usuario->id === auth()->id() &&
            $datos['role'] !== $usuario->role
        ) {
            return back()->withInput()->withErrors([
                'role' => 'No puedes cambiar tu propio rol.',
            ]);
        }

        // No permitir eliminar al último administrador.
        if (
            $usuario->role === 'admin' &&
            $datos['role'] !== 'admin' &&
            User::where('role', 'admin')->count() <= 1
        ) {
            return back()->withInput()->withErrors([
                'role' => 'No puedes quitar el último administrador del sistema.',
            ]);
        }

        $usuario->update($datos);

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Usuario actualizado correctamente.');
    }
}
