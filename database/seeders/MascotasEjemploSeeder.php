<?php

namespace Database\Seeders;

use App\Models\ClinicalHistory;
use App\Models\Pet;
use App\Models\PetPhoto;
use Illuminate\Database\Seeder;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Crea 24 mascotas de ejemplo (17 perros y 7 gatos) con su portada, su galería
 * de fotos y un historial clínico de demostración.
 *
 * Las fotos están en database/seeders/fotos (Pexels, licencia gratuita).
 *
 * Es seguro ejecutarlo varias veces: si una mascota ya existe (mismo nombre y
 * especie) se omite, así que no se duplica nada.
 *
 * Uso:  php artisan db:seed --class=MascotasEjemploSeeder
 */
class MascotasEjemploSeeder extends Seeder
{
    public function run(): void
    {
        $base = database_path('seeders/fotos');

        $creadas = 0;
        $omitidas = 0;

        foreach ($this->mascotas() as $m) {

            $pet = Pet::firstOrCreate(
                ['name' => $m['nombre'], 'species' => $m['especie']],
                [
                    'breed'       => $m['raza'],
                    'sex'         => $m['sexo'],
                    'size'        => $m['tamano'],
                    'birth_date'  => now()->subMonths($m['meses'])->toDateString(),
                    'description' => $m['descripcion'],
                    'status'      => 'available',
                ]
            );

            if (!$pet->wasRecentlyCreated) {
                $omitidas++;
                $this->command?->line("  Omitida (ya existe): {$m['nombre']}");
                continue;
            }

            $carpeta = $base . '/' . $m['carpeta'];

            // Portada
            $portada = $carpeta . '/portada.jpg';

            if (is_file($portada)) {
                $pet->update(['photo_path' => $this->guardarFoto($portada, 'pets')]);
            } else {
                $this->command?->warn("  Sin portada: {$m['nombre']} ({$portada})");
            }

            // Galería
            $extras = glob($carpeta . '/galeria_*.jpg') ?: [];
            sort($extras, SORT_NATURAL);

            foreach ($extras as $extra) {
                PetPhoto::create([
                    'pet_id' => $pet->id,
                    'path'   => $this->guardarFoto($extra, 'pets/gallery'),
                ]);
            }

            // Historial clínico de demostración
            $this->crearHistorial($pet, $m);

            $creadas++;
            $this->command?->info("  Creada: {$m['nombre']} (" . (1 + count($extras)) . ' foto(s))');
        }

        $this->command?->newLine();
        $this->command?->info("Listo: {$creadas} mascota(s) creada(s), {$omitidas} omitida(s).");
    }

    private function guardarFoto(string $ruta, string $directorio): string
    {
        return Storage::disk('public')->putFileAs(
            $directorio,
            new File($ruta),
            Str::random(40) . '.jpg'
        );
    }

    private function crearHistorial(Pet $pet, array $m): void
    {
        $cachorro = $m['meses'] < 12;

        if ($m['especie'] === 'Gato') {
            $vacunas = 'Triple felina y antirrábica al día.';
        } elseif ($cachorro) {
            $vacunas = 'Primeras dosis aplicadas. Refuerzos pendientes según calendario.';
        } else {
            $vacunas = 'Esquema completo al día (parvovirus, moquillo y antirrábica).';
        }

        ClinicalHistory::create([
            'pet_id'             => $pet->id,
            'weight'             => $m['peso'],
            'allergies'          => 'Ninguna conocida.',
            'medical_conditions' => 'Sin condiciones médicas registradas.',
            'vaccinations'       => $vacunas,
            'sterilized'         => $m['esterilizado'],
            'observations'       => 'Datos de ejemplo para demostración del sistema.',
        ]);
    }

    private function mascotas(): array
    {
        return [
            [
                'carpeta' => 'Perros/Thor', 'nombre' => 'Thor', 'especie' => 'Perro',
                'raza' => 'Husky Siberiano', 'sexo' => 'Macho', 'tamano' => 'Grande',
                'meses' => 36, 'peso' => 24, 'esterilizado' => true,
                'descripcion' => 'Husky de ojos de distinto color. Muy enérgico: necesita espacio y paseos largos.',
            ],
            [
                'carpeta' => 'Perros/Luna', 'nombre' => 'Estrella', 'especie' => 'Perro',
                'raza' => 'Husky Siberiano', 'sexo' => 'Hembra', 'tamano' => 'Mediano',
                'meses' => 24, 'peso' => 20, 'esterilizado' => true,
                'descripcion' => 'Cariñosa y juguetona. Le encanta el frío y correr.',
            ],
            [
                'carpeta' => 'Perros/Artico', 'nombre' => 'Ártico', 'especie' => 'Perro',
                'raza' => 'Husky Siberiano', 'sexo' => 'Macho', 'tamano' => 'Grande',
                'meses' => 48, 'peso' => 26, 'esterilizado' => true,
                'descripcion' => 'Tranquilo y observador. Se lleva bien con otros perros.',
            ],
            [
                'carpeta' => 'Perros/Kira', 'nombre' => 'Kira', 'especie' => 'Perro',
                'raza' => 'Husky Siberiano', 'sexo' => 'Hembra', 'tamano' => 'Mediano',
                'meses' => 60, 'peso' => 21, 'esterilizado' => true,
                'descripcion' => 'Siempre sonriente. Muy sociable con niños y visitas.',
            ],
            [
                'carpeta' => 'Perros/Bruno', 'nombre' => 'Bruno', 'especie' => 'Perro',
                'raza' => 'Husky Siberiano', 'sexo' => 'Macho', 'tamano' => 'Mediano',
                'meses' => 36, 'peso' => 22, 'esterilizado' => true,
                'descripcion' => 'Curioso y divertido. Ya está acostumbrado al arnés y a pasear con correa.',
            ],
            [
                'carpeta' => 'Perros/Shiva', 'nombre' => 'Shiva', 'especie' => 'Perro',
                'raza' => 'Husky Siberiano', 'sexo' => 'Hembra', 'tamano' => 'Mediano',
                'meses' => 48, 'peso' => 19, 'esterilizado' => true,
                'descripcion' => 'Dulce y tranquila, de mirada azul intensa.',
            ],
            [
                'carpeta' => 'Perros/Copo', 'nombre' => 'Copo', 'especie' => 'Perro',
                'raza' => 'Husky Siberiano', 'sexo' => 'Macho', 'tamano' => 'Pequeño',
                'meses' => 3, 'peso' => 5.5, 'esterilizado' => false,
                'descripcion' => 'Cachorro juguetón de ojos azules. Necesita socialización y mucha atención.',
            ],
            [
                'carpeta' => 'Perros/Ceniza', 'nombre' => 'Ceniza', 'especie' => 'Perro',
                'raza' => 'Husky Siberiano', 'sexo' => 'Hembra', 'tamano' => 'Pequeño',
                'meses' => 3, 'peso' => 5.0, 'esterilizado' => false,
                'descripcion' => 'Cachorra gris, muy apegada a su hermano. Activa y curiosa.',
            ],
            [
                'carpeta' => 'Perros/Pelusa', 'nombre' => 'Pelusa', 'especie' => 'Perro',
                'raza' => 'Husky Siberiano', 'sexo' => 'Hembra', 'tamano' => 'Pequeño',
                'meses' => 2, 'peso' => 3.8, 'esterilizado' => false,
                'descripcion' => 'Cachorra curiosa que explora todo a su paso.',
            ],
            [
                'carpeta' => 'Perros/Simba', 'nombre' => 'Simba', 'especie' => 'Perro',
                'raza' => 'Golden Retriever', 'sexo' => 'Macho', 'tamano' => 'Grande',
                'meses' => 48, 'peso' => 31, 'esterilizado' => true,
                'descripcion' => 'Alegre y muy bueno con los niños. Le encanta jugar con la pelota.',
            ],
            [
                'carpeta' => 'Perros/Miel', 'nombre' => 'Miel', 'especie' => 'Perro',
                'raza' => 'Golden Retriever', 'sexo' => 'Hembra', 'tamano' => 'Grande',
                'meses' => 72, 'peso' => 29, 'esterilizado' => true,
                'descripcion' => 'Dulce y obediente. Ideal para una familia.',
            ],
            [
                'carpeta' => 'Perros/Rocky', 'nombre' => 'Rocky', 'especie' => 'Perro',
                'raza' => 'Rottweiler', 'sexo' => 'Macho', 'tamano' => 'Grande',
                'meses' => 60, 'peso' => 42, 'esterilizado' => true,
                'descripcion' => 'Leal y protector. Con entrenamiento básico y mucho cariño.',
            ],
            [
                'carpeta' => 'Perros/Zeus', 'nombre' => 'Zeus', 'especie' => 'Perro',
                'raza' => 'Rottweiler', 'sexo' => 'Macho', 'tamano' => 'Grande',
                'meses' => 48, 'peso' => 45, 'esterilizado' => true,
                'descripcion' => 'Tranquilo en casa y muy apegado a su persona.',
            ],
            [
                'carpeta' => 'Perros/Algodon', 'nombre' => 'Algodón', 'especie' => 'Perro',
                'raza' => 'Pomerania', 'sexo' => 'Hembra', 'tamano' => 'Pequeño',
                'meses' => 36, 'peso' => 3.0, 'esterilizado' => true,
                'descripcion' => 'Pequeña bola de pelo, ideal para apartamento.',
            ],
            [
                'carpeta' => 'Perros/Nube', 'nombre' => 'Nube', 'especie' => 'Perro',
                'raza' => 'Spitz japonés', 'sexo' => 'Hembra', 'tamano' => 'Mediano',
                'meses' => 24, 'peso' => 9.0, 'esterilizado' => true,
                'descripcion' => 'Blanca y esponjosa. Le encanta pasear.',
            ],
            [
                'carpeta' => 'Perros/Canela', 'nombre' => 'Canela', 'especie' => 'Perro',
                'raza' => 'Border Collie', 'sexo' => 'Hembra', 'tamano' => 'Mediano',
                'meses' => 36, 'peso' => 17, 'esterilizado' => true,
                'descripcion' => 'Muy inteligente. Necesita ejercicio y actividad mental.',
            ],
            [
                'carpeta' => 'Perros/Oreo', 'nombre' => 'Oreo', 'especie' => 'Perro',
                'raza' => 'Border Collie', 'sexo' => 'Macho', 'tamano' => 'Mediano',
                'meses' => 24, 'peso' => 18, 'esterilizado' => true,
                'descripcion' => 'Veloz y atento. Aprende trucos rápidamente.',
            ],
            [
                'carpeta' => 'Gatos/Sombra', 'nombre' => 'Sombra', 'especie' => 'Gato',
                'raza' => 'Común europeo (negro)', 'sexo' => 'Macho', 'tamano' => 'Mediano',
                'meses' => 24, 'peso' => 4.5, 'esterilizado' => true,
                'descripcion' => 'Gato negro tranquilo y observador.',
            ],
            [
                'carpeta' => 'Gatos/Noche', 'nombre' => 'Noche', 'especie' => 'Gato',
                'raza' => 'Común europeo (negro)', 'sexo' => 'Hembra', 'tamano' => 'Mediano',
                'meses' => 12, 'peso' => 3.8, 'esterilizado' => true,
                'descripcion' => 'Ágil y curiosa. Le gusta trepar y mirar desde lo alto.',
            ],
            [
                'carpeta' => 'Gatos/Mia', 'nombre' => 'Mía', 'especie' => 'Gato',
                'raza' => 'Siamés', 'sexo' => 'Hembra', 'tamano' => 'Mediano',
                'meses' => 36, 'peso' => 3.6, 'esterilizado' => true,
                'descripcion' => 'Muy comunicativa y apegada a las personas.',
            ],
            [
                'carpeta' => 'Gatos/Cleo', 'nombre' => 'Cleo', 'especie' => 'Gato',
                'raza' => 'Siamés', 'sexo' => 'Hembra', 'tamano' => 'Mediano',
                'meses' => 48, 'peso' => 4.0, 'esterilizado' => true,
                'descripcion' => 'Elegante e independiente, pero cariñosa.',
            ],
            [
                'carpeta' => 'Gatos/Nieve', 'nombre' => 'Nieve', 'especie' => 'Gato',
                'raza' => 'Persa', 'sexo' => 'Hembra', 'tamano' => 'Mediano',
                'meses' => 60, 'peso' => 4.2, 'esterilizado' => true,
                'descripcion' => 'Pelaje blanco y largo; requiere cepillado frecuente.',
            ],
            [
                'carpeta' => 'Gatos/Humo', 'nombre' => 'Humo', 'especie' => 'Gato',
                'raza' => 'Azul Ruso', 'sexo' => 'Macho', 'tamano' => 'Mediano',
                'meses' => 36, 'peso' => 4.8, 'esterilizado' => true,
                'descripcion' => 'Reservado al principio, muy fiel después.',
            ],
            [
                'carpeta' => 'Gatos/Merlin', 'nombre' => 'Merlín', 'especie' => 'Gato',
                'raza' => 'Azul Ruso', 'sexo' => 'Macho', 'tamano' => 'Mediano',
                'meses' => 24, 'peso' => 4.4, 'esterilizado' => true,
                'descripcion' => 'Explorador y juguetón.',
            ],
        ];
    }
}
