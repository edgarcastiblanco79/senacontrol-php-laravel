<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Usuario\UsuarioController;
use App\Http\Controllers\Vehiculo\VehiculoController;
use App\Http\Controllers\Equipo\EquipoController;

/*
|--------------------------------------------------------------------------
| Página de inicio
|--------------------------------------------------------------------------
| Si el usuario está autenticado -> dashboard
| Si no está autenticado -> welcome
*/
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : view('welcome');
})->name('welcome');

/*
|--------------------------------------------------------------------------
| Rutas protegidas (Jetstream / Auth)
|--------------------------------------------------------------------------
*/
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Usuarios
    Route::resource('usuario', UsuarioController::class)->names('usuario');
    Route::get('/usuarios/buscar-documento', [UsuarioController::class, 'buscarDocumento'])
        ->name('usuarios.buscarDocumento');

    // Vehículos
    Route::resource('vehiculos', VehiculoController::class)->names('vehiculos');

    // Equipos
    Route::resource('equipos', EquipoController::class)->names('equipos');
});
