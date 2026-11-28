<?php

namespace Tests\Feature;

use App\Models\Pet;
use App\Models\PetPhoto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FotosMascotaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    // Imagen PNG mínima y válida (no necesita la extensión GD de PHP)
    private function imagen(string $nombre = 'foto.png'): UploadedFile
    {
        $png = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg=='
        );

        return UploadedFile::fake()->createWithContent($nombre, $png);
    }

    private function personal(): User
    {
        return User::factory()->create(['role' => 'staff']);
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

    public function test_el_personal_sube_varias_fotos_a_la_galeria(): void
    {
        $mascota = $this->mascota(['photo_path' => 'pets/portada.jpg']);

        $this->actingAs($this->personal())
            ->post(route('mascotas.fotos.store', $mascota), [
                'photos' => [$this->imagen('a.png'), $this->imagen('b.png')],
            ])
            ->assertSessionHas('success');

        $this->assertSame(2, $mascota->photos()->count());

        foreach ($mascota->photos as $foto) {
            Storage::disk('public')->assertExists($foto->path);
        }
    }

    public function test_si_no_hay_portada_la_primera_foto_pasa_a_ser_la_portada(): void
    {
        $mascota = $this->mascota();

        $this->actingAs($this->personal())
            ->post(route('mascotas.fotos.store', $mascota), [
                'photos' => [$this->imagen('a.png'), $this->imagen('b.png')],
            ]);

        $mascota->refresh();

        $this->assertNotNull($mascota->photo_path);
        $this->assertSame(1, $mascota->photos()->count());
    }

    public function test_no_se_aceptan_archivos_que_no_son_imagenes(): void
    {
        $mascota = $this->mascota(['photo_path' => 'pets/portada.jpg']);

        $this->actingAs($this->personal())
            ->post(route('mascotas.fotos.store', $mascota), [
                'photos' => [UploadedFile::fake()->createWithContent('virus.pdf', 'no soy una imagen')],
            ])
            ->assertSessionHasErrors('photos.0');

        $this->assertSame(0, $mascota->photos()->count());
    }

    public function test_la_galeria_respeta_el_limite_de_fotos(): void
    {
        $mascota = $this->mascota(['photo_path' => 'pets/portada.jpg']);

        for ($i = 1; $i <= 10; $i++) {
            PetPhoto::create(['pet_id' => $mascota->id, 'path' => "pets/gallery/{$i}.jpg"]);
        }

        $this->actingAs($this->personal())
            ->post(route('mascotas.fotos.store', $mascota), [
                'photos' => [$this->imagen()],
            ])
            ->assertSessionHas('error');

        $this->assertSame(10, $mascota->photos()->count());
    }

    public function test_eliminar_una_foto_borra_el_registro_y_el_archivo(): void
    {
        $mascota = $this->mascota(['photo_path' => 'pets/portada.jpg']);

        Storage::disk('public')->put('pets/gallery/x.jpg', 'contenido');
        $foto = PetPhoto::create(['pet_id' => $mascota->id, 'path' => 'pets/gallery/x.jpg']);

        $this->actingAs($this->personal())
            ->delete(route('mascotas.fotos.destroy', [$mascota, $foto]))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('pet_photos', ['id' => $foto->id]);
        Storage::disk('public')->assertMissing('pets/gallery/x.jpg');
    }

    public function test_hacer_portada_intercambia_con_la_portada_actual(): void
    {
        $mascota = $this->mascota(['photo_path' => 'pets/vieja.jpg']);
        $foto    = PetPhoto::create(['pet_id' => $mascota->id, 'path' => 'pets/gallery/nueva.jpg']);

        $this->actingAs($this->personal())
            ->put(route('mascotas.fotos.cover', [$mascota, $foto]))
            ->assertSessionHas('success');

        $this->assertSame('pets/gallery/nueva.jpg', $mascota->fresh()->photo_path);
        $this->assertSame('pets/vieja.jpg', $foto->fresh()->path);
    }

    public function test_no_se_puede_tocar_la_foto_de_otra_mascota(): void
    {
        $a    = $this->mascota(['name' => 'Sasha']);
        $b    = $this->mascota(['name' => 'Rocky']);
        $foto = PetPhoto::create(['pet_id' => $b->id, 'path' => 'pets/gallery/b.jpg']);

        $this->actingAs($this->personal())
            ->delete(route('mascotas.fotos.destroy', [$a, $foto]))
            ->assertNotFound();

        $this->assertDatabaseHas('pet_photos', ['id' => $foto->id]);
    }

    public function test_un_adoptante_no_puede_administrar_fotos(): void
    {
        $adoptante = User::factory()->create(['role' => 'adopter']);
        $mascota   = $this->mascota();

        $this->actingAs($adoptante)
            ->post(route('mascotas.fotos.store', $mascota), ['photos' => [$this->imagen()]])
            ->assertForbidden();
    }

    public function test_el_catalogo_muestra_el_carrusel_con_varias_fotos(): void
    {
        $mascota = $this->mascota(['photo_path' => 'pets/portada.jpg']);
        PetPhoto::create(['pet_id' => $mascota->id, 'path' => 'pets/gallery/1.jpg']);

        $this->get(route('catalog.show', $mascota))
            ->assertOk()
            ->assertSee('galeriaMascota', false);
    }
}
