<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\EquipoController;
use App\Http\Controllers\EquipoImagenController;
use App\Http\Controllers\PrestamosController;
use App\Http\Controllers\CalendarioController;
use App\Http\Controllers\ReporteController;
use App\Http\Middleware\VerificarUsuarioActivo;

// Ruta principal.
Route::get('/', function () {
    return redirect()->route('login');
});

// Rutas para usuarios no autenticados.
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

});

// Rutas para usuarios autenticados con cuentas activas.
Route::middleware(['auth', VerificarUsuarioActivo::class])->group(function () {

    // Pantalla principal del sistema.
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Cerrar sesión.
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Gestión de usuarios.
    Route::middleware('can:gestionar-usuarios')->group(function () {

        Route::get('/usuarios', [UsuarioController::class, 'index'])
            ->name('usuarios.index');

        Route::post('/usuarios', [UsuarioController::class, 'procesar'])
            ->name('usuarios.procesar');

    });

    // Gestión de categorías.
    Route::middleware('can:gestionar-categorias')->group(function () {

        Route::get('/categorias', [CategoriaController::class, 'index'])
            ->name('categorias.index');

        Route::post('/categorias', [CategoriaController::class, 'procesar'])
            ->name('categorias.procesar');

    });

    // Gestión de proveedores.
    Route::middleware('can:gestionar-proveedores')->group(function () {

        Route::get('/proveedores', [ProveedorController::class, 'index'])
            ->name('proveedores.index');

        Route::post('/proveedores', [ProveedorController::class, 'procesar'])
            ->name('proveedores.procesar');

    });

    // Consulta de equipos e imágenes.
    Route::middleware('can:consultar-equipos')->group(function () {

        // Muestra el listado de equipos.
        Route::get('/equipos', [EquipoController::class, 'index'])
            ->name('equipos.index');

        // Permite visualizar las imágenes de los equipos.
        Route::get('/equipos/imagenes/{imagen}', [EquipoImagenController::class, 'show'])
            ->name('equipos.imagenes.show');

    });

    // Gestión de equipos.
    Route::middleware('can:gestionar-equipos')->group(function () {

        // Registra un nuevo equipo.
        Route::post('/equipos', [EquipoController::class, 'store'])
            ->name('equipos.store');

        // Actualiza los datos de un equipo existente.
        Route::put('/equipos/{equipo}', [EquipoController::class, 'update'])
            ->name('equipos.update');

        // Elimina lógicamente un equipo existente.
        Route::delete('/equipos/{equipo}', [EquipoController::class, 'destroy'])
            ->name('equipos.destroy');

    });

    // Consulta de préstamos.
    Route::middleware('can:consultar-prestamos')->group(function () {

        // Muestra el listado de préstamos.
        Route::get('/prestamos', [PrestamosController::class, 'index'])
            ->name('prestamos.index');

        // Muestra el detalle de un préstamo.
        Route::get('/prestamos/{id}', [PrestamosController::class, 'detalle'])
            ->whereNumber('id')
            ->name('prestamos.detalle');

    });

    // Gestión de préstamos.
    Route::middleware('can:gestionar-prestamos')->group(function () {

        // Recibe los datos para crear un préstamo.
        Route::post('/prestamos', [PrestamosController::class, 'crear'])
            ->name('prestamos.crear');

        // Cambia el estado de un préstamo.
        Route::post('/prestamos/{id}/estado', [PrestamosController::class, 'cambiarEstado'])
            ->whereNumber('id')
            ->name('prestamos.cambiarEstado');

        // Registra la prórroga de un préstamo.
        Route::post('/prestamos/{id}/prorroga', [PrestamosController::class, 'prorrogar'])
            ->whereNumber('id')
            ->name('prestamos.prorrogar');

        // Registra la devolución de equipos de un préstamo.
        Route::post('/prestamos/{id}/devolucion', [PrestamosController::class, 'devolver'])
            ->whereNumber('id')
            ->name('prestamos.devolver');

    });

    // Consulta de reportes.
    Route::middleware('can:consultar-reportes')->group(function () {

        // Muestra los dispositivos reservados por usuario.
        Route::get('/reportes/dispositivos-por-usuario', [ReporteController::class, 'index'])
            ->name('reportes.reservas-usuario');

        // Muestra los dispositivos de mayor uso.
        Route::get('/reportes/dispositivos-mayor-uso', [ReporteController::class, 'mayorUso'])
            ->name('reportes.mayor-uso');

    });

    // Consulta del calendario de disponibilidad.
    Route::get('/calendario', [CalendarioController::class, 'index'])
        ->middleware('can:consultar-calendario')
        ->name('calendario.index');

});