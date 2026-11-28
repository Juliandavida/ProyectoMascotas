<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class ExternalApiController extends Controller
{
    // Consume la API pública Dog CEO (https://dog.ceo/dog-api/)
    public function perroAleatorio()
    {
        try {
            $respuesta = Http::timeout(6)
                ->acceptJson()
                ->get('https://dog.ceo/api/breeds/image/random');

            if ($respuesta->successful() && $respuesta->json('status') === 'success') {
                return response()->json([
                    'ok'     => true,
                    'imagen' => $respuesta->json('message'),
                ]);
            }
        } catch (\Throwable $e) {
            // Si el servicio externo no responde, se devuelve un error controlado.
        }

        return response()->json([
            'ok'      => false,
            'mensaje' => 'No se pudo consultar el servicio externo.',
        ], 502);
    }
}
