<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\PublicPetController;
use App\Http\Controllers\ClinicalHistoryController;
use App\Http\Controllers\AdoptionApplicationController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PetPhotoController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ListadoController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\ExternalApiController;

// Página inicial
Route::view('/', 'welcome')->name('home');

// Autenticación
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    Route::get('/registro', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/registro', [AuthController::class, 'register'])
        ->name('register.submit');

    // Recuperar contraseña
    Route::get('/olvide-contrasena', [PasswordResetController::class, 'request'])
        ->name('password.request');

    Route::post('/olvide-contrasena', [PasswordResetController::class, 'email'])
        ->name('password.email');

    Route::get('/restablecer-contrasena/{token}', [PasswordResetController::class, 'reset'])
        ->name('password.reset');

    Route::post('/restablecer-contrasena', [PasswordResetController::class, 'update'])
        ->name('password.update');
});

// Catálogo público
Route::get('/catalogo', [PublicPetController::class, 'index'])
    ->name('catalog.index');

Route::get('/catalogo/{pet}', [PublicPetController::class, 'show'])
    ->name('catalog.show');

// Rutas para usuarios autenticados
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Perfil (disponible para todos los roles)
    Route::get('/perfil', [ProfileController::class, 'edit'])
        ->name('perfil.edit');

    Route::put('/perfil', [ProfileController::class, 'update'])
        ->name('perfil.update');

    Route::put('/perfil/password', [ProfileController::class, 'password'])
        ->name('perfil.password');

    // Consumo de una API externa (Dog CEO), disponible para todos los roles
    Route::get('/externo/perro-aleatorio', [ExternalApiController::class, 'perroAleatorio'])
        ->name('externo.perro');

    // Administración exclusiva de usuarios
    Route::middleware('role:admin')->group(function () {

        Route::get('/usuarios', [AdminUserController::class, 'index'])
            ->name('usuarios.index');

        Route::get('/usuarios/{usuario}/editar', [AdminUserController::class, 'edit'])
            ->name('usuarios.edit');

        Route::put('/usuarios/{usuario}', [AdminUserController::class, 'update'])
            ->name('usuarios.update');
    });

    // Administración y personal del refugio
    Route::middleware('role:admin,staff')->group(function () {

        // Gestión de mascotas
        Route::resource('mascotas', PetController::class)
            ->except(['show']);

        // Galería de fotografías de la mascota
        Route::post('/mascotas/{mascota}/fotos',
            [PetPhotoController::class, 'store'])
            ->name('mascotas.fotos.store');

        Route::put('/mascotas/{mascota}/fotos/{foto}/portada',
            [PetPhotoController::class, 'cover'])
            ->name('mascotas.fotos.cover');

        Route::delete('/mascotas/{mascota}/fotos/{foto}',
            [PetPhotoController::class, 'destroy'])
            ->name('mascotas.fotos.destroy');

        // Historial clínico
        Route::get('/historiales',
            [ClinicalHistoryController::class, 'index'])
            ->name('historial.index');

        Route::get('/mascotas/{mascota}/historial-clinico',
            [ClinicalHistoryController::class, 'show'])
            ->name('historial.show');

        Route::get('/mascotas/{mascota}/historial-clinico/crear',
            [ClinicalHistoryController::class, 'create'])
            ->name('historial.create');

        Route::post('/mascotas/{mascota}/historial-clinico',
            [ClinicalHistoryController::class, 'store'])
            ->name('historial.store');

        Route::get('/mascotas/{mascota}/historial-clinico/editar',
            [ClinicalHistoryController::class, 'edit'])
            ->name('historial.edit');

        Route::put('/mascotas/{mascota}/historial-clinico',
            [ClinicalHistoryController::class, 'update'])
            ->name('historial.update');

        // Solicitudes de adopción
        Route::get('/adopciones',
            [AdoptionApplicationController::class, 'index'])
            ->name('adopciones.index');

        Route::get('/adopciones/{solicitud}',
            [AdoptionApplicationController::class, 'show'])
            ->name('adopciones.show');

        Route::put('/adopciones/{solicitud}',
            [AdoptionApplicationController::class, 'update'])
            ->name('adopciones.update');

        Route::post('/adopciones/{solicitud}/confirmar-entrega',
            [AdoptionApplicationController::class, 'complete'])
            ->name('adopciones.complete');

        Route::post('/adopciones/{solicitud}/cancelar',
            [AdoptionApplicationController::class, 'cancel'])
            ->name('adopciones.cancel');

        // Certificados
        Route::get('/adopciones/{solicitud}/certificado',
            [AdoptionApplicationController::class, 'certificate'])
            ->name('adopciones.certificate');

        Route::get('/certificados',
            [AdoptionApplicationController::class, 'certificates'])
            ->name('certificados.index');

        // Listados con DataTables (mascotas y solicitudes)
        Route::get('/listados', [ListadoController::class, 'index'])
            ->name('listados.index');

        // Informe en PDF
        Route::get('/informes/mascotas', [ReporteController::class, 'mascotas'])
            ->name('informes.mascotas');
    });

    // Funciones exclusivas de adoptantes
    Route::middleware('role:adopter')->group(function () {

        Route::get('/mascotas/{mascota}/solicitar-adopcion',
            [AdoptionApplicationController::class, 'create'])
            ->name('adopciones.create');

        Route::post('/mascotas/{mascota}/solicitar-adopcion',
            [AdoptionApplicationController::class, 'store'])
            ->name('adopciones.store');

        Route::get('/mis-adopciones',
            [AdoptionApplicationController::class, 'mine'])
            ->name('mis-adopciones');

        Route::get('/mis-adopciones/{solicitud}/certificado',
            [AdoptionApplicationController::class, 'myCertificate'])
            ->name('mis-adopciones.certificate');
    });

    // Cerrar sesión
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
