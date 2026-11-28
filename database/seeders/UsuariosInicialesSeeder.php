<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UsuariosInicialesSeeder extends Seeder
{
    /**
     * Crea un administrador, un miembro del personal y un adoptante de ejemplo.
     * Es seguro ejecutarlo varias veces: no duplica usuarios existentes.
     *
     * IMPORTANTE: cambia estas contraseñas antes de usar el sistema en producción.
     */
    public function run(): void
    {
        $usuarios = [
            ['name' => 'Administrador', 'email' => 'admin@refugio.test',    'role' => 'admin'],
            ['name' => 'Personal',      'email' => 'personal@refugio.test', 'role' => 'staff'],
            ['name' => 'Adoptante',     'email' => 'adoptante@refugio.test', 'role' => 'adopter'],
        ];

        foreach ($usuarios as $datos) {
            User::firstOrCreate(
                ['email' => $datos['email']],
                [
                    'name'     => $datos['name'],
                    'password' => 'Refugio12345', // se cifra automáticamente (cast "hashed")
                    'role'     => $datos['role'],
                ]
            );
        }
    }
}
