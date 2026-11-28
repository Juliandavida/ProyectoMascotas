<?php

namespace Tests\Feature;

use App\Models\Pet;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class NuevasFuncionesTest extends TestCase
{
    use RefreshDatabase;

    private function mascota(string $nombre, string $estado = 'available'): Pet
    {
        return Pet::create([
            'name'    => $nombre,
            'species' => 'Perro',
            'sex'     => 'Hembra',
            'status'  => $estado,
        ]);
    }

    // ---------- API propia ----------

    public function test_la_api_lista_solo_mascotas_disponibles(): void
    {
        $this->mascota('Luna');
        $this->mascota('Rocky', 'adopted');

        $this->getJson('/api/mascotas')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.nombre', 'Luna');
    }

    public function test_la_api_devuelve_404_si_la_mascota_no_esta_disponible(): void
    {
        $adoptada = $this->mascota('Rocky', 'adopted');

        $this->getJson('/api/mascotas/' . $adoptada->id)->assertNotFound();
    }

    public function test_la_api_entrega_estadisticas(): void
    {
        $this->mascota('Luna');
        $this->mascota('Rocky', 'adopted');

        $this->getJson('/api/estadisticas')
            ->assertOk()
            ->assertJsonPath('mascotas.total', 2)
            ->assertJsonPath('mascotas.disponible', 1)
            ->assertJsonPath('mascotas.adoptada', 1);
    }

    // ---------- Listados (DataTables) y PDF ----------

    public function test_el_personal_ve_los_listados_y_el_adoptante_no(): void
    {
        $this->mascota('Luna');

        $this->actingAs(User::factory()->create(['role' => 'staff']))
            ->get('/listados')
            ->assertOk()
            ->assertSee('tablaMascotas');

        $this->actingAs(User::factory()->create(['role' => 'adopter']))
            ->get('/listados')
            ->assertForbidden();
    }

    public function test_el_personal_descarga_el_informe_pdf(): void
    {
        $this->mascota('Luna');

        $respuesta = $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get(route('informes.mascotas'));

        $respuesta->assertOk();
        $respuesta->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $respuesta->getContent());
    }

    public function test_el_adoptante_no_puede_descargar_el_informe(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'adopter']))
            ->get(route('informes.mascotas'))
            ->assertForbidden();
    }

    // ---------- Gráfico en el panel ----------

    public function test_el_panel_del_administrador_muestra_los_graficos(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('graficoMascotas')
            ->assertSee('graficoSolicitudes');
    }

    // ---------- Recuperar contraseña ----------

    public function test_se_muestra_el_formulario_de_recuperar_contrasena(): void
    {
        $this->get('/olvide-contrasena')->assertOk();
    }

    public function test_se_envia_el_enlace_de_recuperacion(): void
    {
        Notification::fake();

        $usuario = User::factory()->create(['role' => 'adopter']);

        $this->post('/olvide-contrasena', ['email' => $usuario->email])
            ->assertSessionHas('status');

        Notification::assertSentTo($usuario, ResetPassword::class);
    }

    // ---------- API externa (simulada) ----------

    public function test_se_consume_la_api_externa_de_perros(): void
    {
        Http::fake([
            'dog.ceo/*' => Http::response([
                'status'  => 'success',
                'message' => 'https://images.dog.ceo/breeds/akita/foto.jpg',
            ]),
        ]);

        $this->actingAs(User::factory()->create(['role' => 'adopter']))
            ->getJson(route('externo.perro'))
            ->assertOk()
            ->assertJson(['ok' => true]);
    }

    public function test_si_la_api_externa_falla_se_responde_un_error_controlado(): void
    {
        Http::fake([
            'dog.ceo/*' => Http::response([], 500),
        ]);

        $this->actingAs(User::factory()->create(['role' => 'adopter']))
            ->getJson(route('externo.perro'))
            ->assertStatus(502)
            ->assertJson(['ok' => false]);
    }
}
