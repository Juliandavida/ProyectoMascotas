<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Support\SimplePdf;

class ReporteController extends Controller
{
    private const ESTADOS = [
        'available' => 'Disponible',
        'reserved'  => 'Reservada',
        'adopted'   => 'Adoptada',
    ];

    // Informe de mascotas en PDF (descarga)
    public function mascotas()
    {
        $mascotas = Pet::orderBy('name')->get();

        $pdf = new SimplePdf();
        $pdf->text('Informe de mascotas', 20, true, 4);
        $pdf->text('ProyectoRefugio - generado el ' . now()->format('d/m/Y H:i'), 9, false, 12);

        $pdf->text('Resumen', 12, true);
        $pdf->text('Total de mascotas: ' . $mascotas->count(), 10, false, 3);

        foreach (self::ESTADOS as $clave => $etiqueta) {
            $pdf->text($etiqueta . ': ' . $mascotas->where('status', $clave)->count(), 10, false, 3);
        }

        $pdf->space(12);
        $pdf->text('Detalle', 12, true, 8);

        $filas = $mascotas->map(fn ($m) => [
            $m->name,
            $m->species,
            $m->breed ?? '-',
            $m->sex,
            $m->size ?? '-',
            self::ESTADOS[$m->status] ?? $m->status,
        ])->all();

        $pdf->table(
            ['Nombre', 'Especie', 'Raza', 'Sexo', 'Tamaño', 'Estado'],
            [100, 70, 120, 60, 65, 100],
            $filas
        );

        return response($pdf->output(), 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="informe-mascotas.pdf"',
        ]);
    }
}
