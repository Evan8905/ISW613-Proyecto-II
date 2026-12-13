<?php

use App\Http\Controllers\DashboardController;

use App\Http\Controllers\AuthController;

use App\Http\Controllers\UsuarioController;

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CategoriaController;
use App\Http\Middleware\VerificarUsuarioActivo;

use App\Http\Controllers\ProveedorController;

// Ruta principal
Route::get('/', function () {
    return redirect()->route('login');
});

// Rutas para usuarios no autenticados
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

});

// Rutas para usuarios autenticados con cuentas activas
Route::middleware(['auth', VerificarUsuarioActivo::class])->group(function () {

    // Pantalla principal del sistema
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Cerrar sesión
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    //Gestion de categorias
    //Se con le metodo GET
    Route::get('/categorias', [CategoriaController::class, 'index'])->middleware('can:gestionar-categorias')
        ->name('categorias.index');
    //Se maneja con el Metodo POST
     Route::post('/categorias', [CategoriaController::class, 'procesar'])
        ->middleware('can:gestionar-categorias')
        ->name('categorias.procesar');

    //Gestion de proveedores
    //se maneja con el metodo GET
    Route::get('/proveedores', [ProveedorController::class, 'index'])->middleware('can:gestionar-proveedores')
        ->name('proveedores.index');
    //Se maneja con el Metodo POST
     Route::post('/proveedores', [ProveedorController::class, 'procesar'])->middleware('can:gestionar-proveedores')
        ->name('proveedores.procesar');

    //Gestion de reservas
    //se maneja con el metodo GET
    Route::get('/reservas', [reservasController::class, 'index'])->middleware('can:gestionar-reservas')
        ->name('reservas.index');
    //Se maneja con el Metodo POST
     Route::post('/reservas', [reservasController::class, 'procesar'])->middleware('can:gestionar-reservas')
        ->name('reservas.procesar');


    // Gestión de usuarios
    Route::middleware('can:gestionar-usuarios')->group(function () {

        Route::get('/usuarios', [UsuarioController::class, 'index'])
            ->name('usuarios.index');

        Route::post('/usuarios', [UsuarioController::class, 'procesar'])
            ->name('usuarios.procesar');

    });

});
