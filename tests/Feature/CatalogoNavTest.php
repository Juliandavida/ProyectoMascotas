<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogoNavTest extends TestCase
{
    use RefreshDatabase;

    public function test_el_invitado_ve_iniciar_sesion_y_crear_cuenta(): void
    {
        $this->get('/catalogo')
            ->assertOk()
            ->assertSee('Iniciar sesión')
            ->assertSee('Crear cuenta');
    }

    public function test_el_usuario_con_sesion_no_ve_iniciar_sesion_ni_crear_cuenta(): void
    {
        $adoptante = User::factory()->create(['role' => 'adopter']);

        $this->actingAs($adoptante)
            ->get('/catalogo')
            ->assertOk()
            ->assertDontSee('Iniciar sesión')
            ->assertDontSee('Crear cuenta')
            ->assertSee('Mi panel')
            ->assertSee('Salir');
    }
}
