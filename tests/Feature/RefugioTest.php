<?php

namespace Tests\Feature;

use App\Models\AdoptionApplication;
use App\Models\AdoptionCertificate;
use App\Models\Pet;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RefugioTest extends TestCase
{
    use RefreshDatabase;

    // ------------------------------------------------------------------
    // Ayudantes
    // ------------------------------------------------------------------

    private function usuario(string $rol = 'adopter'): User
    {
        return User::factory()->create(['role' => $rol]);
    }

    private function mascota(array $datos = []): Pet
    {
        return Pet::create(array_merge([
            'name'    => 'Sasha',
            'species' => 'Perro',
            'sex'     => 'Hembra',
            'status'  => 'available',
        ], $datos));
    }

    private function solicitud(User $adoptante, Pet $mascota, string $estado = 'pending'): AdoptionApplication
    {
        return AdoptionApplication::create([
            'user_id'      => $adoptante->id,
            'pet_id'       => $mascota->id,
            'status'       => $estado,
            'housing_type' => 'house',
            'experience'   => 'He tenido perros toda mi vida.',
        ]);
    }

    private function datosSolicitud(array $extra = []): array
    {
        return array_merge([
            'housing_type'   => 'house',
            'has_other_pets' => 0,
            'experience'     => 'He tenido perros toda mi vida.',
            'message'        => 'Quiero darle un hogar.',
        ], $extra);
    }

    // ------------------------------------------------------------------
    // Acceso y permisos
    // ------------------------------------------------------------------

    public function test_invitado_es_redirigido_al_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_cada_rol_puede_abrir_su_panel(): void
    {
        foreach (['admin', 'staff', 'adopter'] as $rol) {
            $this->actingAs($this->usuario($rol))
                ->get('/dashboard')
                ->assertOk();
        }
    }

    public function test_permisos_por_rol(): void
    {
        $admin   = $this->usuario('admin');
        $staff   = $this->usuario('staff');
        $adopter = $this->usuario('adopter');

        $this->actingAs($adopter)->get('/adopciones')->assertForbidden();
        $this->actingAs($adopter)->get('/certificados')->assertForbidden();
        $this->actingAs($adopter)->get('/usuarios')->assertForbidden();
        $this->actingAs($adopter)->get('/historiales')->assertForbidden();

        $this->actingAs($staff)->get('/adopciones')->assertOk();
        $this->actingAs($staff)->get('/historiales')->assertOk();
        $this->actingAs($staff)->get('/usuarios')->assertForbidden();

        $this->actingAs($admin)->get('/usuarios')->assertOk();
    }

    // ------------------------------------------------------------------
    // Solicitudes de adopción
    // ------------------------------------------------------------------

    public function test_no_se_puede_solicitar_dos_veces_la_misma_mascota(): void
    {
        $adoptante = $this->usuario('adopter');
        $mascota   = $this->mascota();
        $url       = route('adopciones.store', $mascota);

        $this->actingAs($adoptante)->post($url, $this->datosSolicitud())
            ->assertRedirect(route('mis-adopciones'));

        $this->actingAs($adoptante)->post($url, $this->datosSolicitud())
            ->assertRedirect(route('mis-adopciones'))
            ->assertSessionHas('error');

        $this->assertSame(1, AdoptionApplication::count());
    }

    public function test_se_puede_volver_a_solicitar_tras_un_rechazo(): void
    {
        $adoptante = $this->usuario('adopter');
        $mascota   = $this->mascota();
        $this->solicitud($adoptante, $mascota, 'rejected');

        $this->actingAs($adoptante)
            ->post(route('adopciones.store', $mascota), $this->datosSolicitud())
            ->assertSessionHas('success');

        $this->assertSame(2, AdoptionApplication::count());
    }

    public function test_la_experiencia_muy_corta_es_rechazada(): void
    {
        $adoptante = $this->usuario('adopter');
        $mascota   = $this->mascota();

        $this->actingAs($adoptante)
            ->post(route('adopciones.store', $mascota), $this->datosSolicitud(['experience' => 'poca']))
            ->assertSessionHasErrors('experience');

        $this->assertSame(0, AdoptionApplication::count());
    }

    public function test_no_se_puede_solicitar_una_mascota_no_disponible(): void
    {
        $adoptante = $this->usuario('adopter');
        $mascota   = $this->mascota(['status' => 'reserved']);

        $this->actingAs($adoptante)
            ->post(route('adopciones.store', $mascota), $this->datosSolicitud())
            ->assertSessionHas('error');

        $this->assertSame(0, AdoptionApplication::count());
    }

    public function test_aprobar_reserva_la_mascota_y_rechaza_las_otras_pendientes(): void
    {
        $admin   = $this->usuario('admin');
        $mascota = $this->mascota();
        $a       = $this->usuario('adopter');
        $b       = $this->usuario('adopter');

        $solicitudA = $this->solicitud($a, $mascota);
        $solicitudB = $this->solicitud($b, $mascota);

        $this->actingAs($admin)
            ->put(route('adopciones.update', $solicitudA), ['status' => 'approved'])
            ->assertSessionHas('success');

        $this->assertSame('approved', $solicitudA->fresh()->status);
        $this->assertSame('reserved', $mascota->fresh()->status);
        $this->assertSame('rejected', $solicitudB->fresh()->status);
    }

    public function test_una_solicitud_ya_revisada_no_se_puede_revisar_otra_vez(): void
    {
        $admin     = $this->usuario('admin');
        $mascota   = $this->mascota(['status' => 'reserved']);
        $solicitud = $this->solicitud($this->usuario('adopter'), $mascota, 'approved');

        $this->actingAs($admin)
            ->put(route('adopciones.update', $solicitud), ['status' => 'rejected'])
            ->assertSessionHas('error');

        $this->assertSame('approved', $solicitud->fresh()->status);
    }

    public function test_confirmar_entrega_genera_el_certificado(): void
    {
        $admin     = $this->usuario('admin');
        $mascota   = $this->mascota(['status' => 'reserved']);
        $solicitud = $this->solicitud($this->usuario('adopter'), $mascota, 'approved');

        $this->actingAs($admin)
            ->post(route('adopciones.complete', $solicitud))
            ->assertRedirect(route('adopciones.certificate', $solicitud));

        $this->assertSame('adopted', $mascota->fresh()->status);
        $this->assertSame('adopted', $solicitud->fresh()->status);
        $this->assertSame(1, AdoptionCertificate::where('adoption_application_id', $solicitud->id)->count());
    }

    public function test_cancelar_la_aprobacion_libera_la_mascota(): void
    {
        $admin     = $this->usuario('admin');
        $mascota   = $this->mascota(['status' => 'reserved']);
        $solicitud = $this->solicitud($this->usuario('adopter'), $mascota, 'approved');

        $this->actingAs($admin)
            ->post(route('adopciones.cancel', $solicitud))
            ->assertSessionHas('success');

        $this->assertSame('available', $mascota->fresh()->status);
        $this->assertSame('rejected', $solicitud->fresh()->status);
    }

    // ------------------------------------------------------------------
    // Certificados
    // ------------------------------------------------------------------

    public function test_un_adoptante_no_puede_ver_el_certificado_de_otro(): void
    {
        $duenio  = $this->usuario('adopter');
        $intruso = $this->usuario('adopter');
        $mascota = $this->mascota(['status' => 'adopted']);

        $solicitud = $this->solicitud($duenio, $mascota, 'adopted');

        AdoptionCertificate::create([
            'adoption_application_id' => $solicitud->id,
            'certificate_code'        => 'ADP-2026-PRUEBA01',
            'issued_at'               => now()->toDateString(),
        ]);

        $this->actingAs($intruso)
            ->get(route('mis-adopciones.certificate', $solicitud))
            ->assertForbidden();

        $this->actingAs($duenio)
            ->get(route('mis-adopciones.certificate', $solicitud))
            ->assertOk();
    }

    // ------------------------------------------------------------------
    // Mascotas
    // ------------------------------------------------------------------

    public function test_no_se_elimina_una_mascota_con_solicitudes_activas(): void
    {
        $staff   = $this->usuario('staff');
        $mascota = $this->mascota();
        $this->solicitud($this->usuario('adopter'), $mascota);

        $this->actingAs($staff)
            ->delete(route('mascotas.destroy', $mascota))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('pets', ['id' => $mascota->id]);
    }

    public function test_se_elimina_una_mascota_sin_solicitudes(): void
    {
        $staff   = $this->usuario('staff');
        $mascota = $this->mascota();

        $this->actingAs($staff)
            ->delete(route('mascotas.destroy', $mascota))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('pets', ['id' => $mascota->id]);
    }

    // ------------------------------------------------------------------
    // Usuarios
    // ------------------------------------------------------------------

    public function test_el_admin_no_puede_cambiar_su_propio_rol(): void
    {
        $admin = $this->usuario('admin');

        $this->actingAs($admin)
            ->put(route('usuarios.update', $admin), [
                'name'  => $admin->name,
                'email' => $admin->email,
                'role'  => 'staff',
            ])
            ->assertSessionHasErrors('role');

        $this->assertSame('admin', $admin->fresh()->role);
    }

    // ------------------------------------------------------------------
    // Perfil
    // ------------------------------------------------------------------

    public function test_el_usuario_actualiza_sus_datos_pero_no_su_rol(): void
    {
        $usuario = $this->usuario('adopter');

        $this->actingAs($usuario)
            ->put(route('perfil.update'), [
                'name'  => 'Nombre Nuevo',
                'email' => 'nuevo@correo.test',
                'role'  => 'admin', // debe ser ignorado
            ])
            ->assertRedirect(route('perfil.edit'));

        $usuario->refresh();

        $this->assertSame('Nombre Nuevo', $usuario->name);
        $this->assertSame('nuevo@correo.test', $usuario->email);
        $this->assertSame('adopter', $usuario->role);
    }

    public function test_cambio_de_contrasena_exige_la_contrasena_actual(): void
    {
        $usuario = $this->usuario('adopter'); // la contraseña del factory es "password"

        $this->actingAs($usuario)
            ->put(route('perfil.password'), [
                'current_password'      => 'incorrecta',
                'password'              => 'ClaveNueva123',
                'password_confirmation' => 'ClaveNueva123',
            ])
            ->assertSessionHasErrors('current_password');

        $this->actingAs($usuario)
            ->put(route('perfil.password'), [
                'current_password'      => 'password',
                'password'              => 'ClaveNueva123',
                'password_confirmation' => 'ClaveNueva123',
            ])
            ->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('ClaveNueva123', $usuario->fresh()->password));
    }
}
