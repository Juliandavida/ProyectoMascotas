<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    // Ver y editar el perfil propio
    public function edit()
    {
        return view('profile.edit', ['user' => auth()->user()]);
    }

    // Actualizar nombre y correo (el rol NO se puede cambiar desde aquí)
    public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ]);

        $user->update($validated);

        return redirect()
            ->route('perfil.edit')
            ->with('success', 'Tus datos fueron actualizados correctamente.');
    }

    // Cambiar contraseña
    public function password(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required|current_password',
            'password'         => 'required|string|min:8|confirmed|different:current_password',
        ]);

        // El modelo User castea 'password' como "hashed", así que se cifra solo.
        auth()->user()->update(['password' => $validated['password']]);

        return redirect()
            ->route('perfil.edit')
            ->with('success', 'Tu contraseña fue cambiada correctamente.');
    }
}
