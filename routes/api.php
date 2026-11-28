<?php

use App\Http\Controllers\Api\PetApiController;
use Illuminate\Support\Facades\Route;

// API pública de solo lectura (prefijo automático: /api)
Route::middleware('throttle:60,1')->group(function () {

    Route::get('/mascotas', [PetApiController::class, 'index'])
        ->name('api.mascotas.index');

    Route::get('/mascotas/{id}', [PetApiController::class, 'show'])
        ->whereNumber('id')
        ->name('api.mascotas.show');

    Route::get('/estadisticas', [PetApiController::class, 'estadisticas'])
        ->name('api.estadisticas');
});
