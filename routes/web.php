<?php

//controller para gestionar las rutas de la aplicacion
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;
use App\Http\Middleware\VerificarUsuarioActivo;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\EquipoController;
use App\Http\Controllers\PrestamosController;
use App\Http\Controllers\CalendarioController;

use App\Http\Controllers\ReporteController;

use App\Http\Controllers\EquipoImagenController;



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


    // pendiente conectar las rutas de reservas y prestamos

    // Gestión de usuarios
    Route::middleware('can:gestionar-usuarios')->group(function () {

        Route::get('/usuarios', [UsuarioController::class, 'index'])
            ->name('usuarios.index');

        Route::post('/usuarios', [UsuarioController::class, 'procesar'])
            ->name('usuarios.procesar');

    });

    // Gestión de equipos
// Consultar equipos únicamente con el permiso correspondiente.
    Route::get('/equipos', [EquipoController::class, 'index'])
        ->middleware('can:consultar-equipos')
        ->name('equipos.index');

    // Registrar un nuevo equipo.
    Route::post('/equipos', [EquipoController::class, 'store'])
        ->middleware('can:gestionar-equipos')
        ->name('equipos.store');

    // Actualizar los datos de un equipo existente.
    Route::put('/equipos/{equipo}', [EquipoController::class, 'update'])
        ->middleware('can:gestionar-equipos')
        ->name('equipos.update');

    // Eliminar lógicamente un equipo existente.
    Route::delete('/equipos/{equipo}', [EquipoController::class, 'destroy'])
        ->middleware('can:gestionar-equipos')
        ->name('equipos.destroy');

    Route::get('/equipos/imagenes/{imagen}', [EquipoImagenController::class, 'show'])
        ->middleware('can:consultar-equipos')
        ->name('equipos.imagenes.show');

    // muestra el listado de prestamos
    Route::get('/prestamos', [PrestamosController::class, 'index'])
        ->name('prestamos.index');

    // muestra el detalle de un prestamo
    Route::get('/prestamos/{id}', [PrestamosController::class, 'detalle'])
        ->whereNumber('id')
        ->name('prestamos.detalle');

    // recibe los datos para crear un prestamo
    Route::post('/prestamos', [PrestamosController::class, 'crear'])
        ->name('prestamos.crear');

    // cambia el estado de un prestamo
    Route::post('/prestamos/{id}/estado', [PrestamosController::class, 'cambiarEstado'])
        ->whereNumber('id')
        ->name('prestamos.cambiarEstado');

    // registra la prorroga de un prestamo
    Route::post('/prestamos/{id}/prorroga', [PrestamosController::class, 'prorrogar'])
        ->whereNumber('id')
        ->name('prestamos.prorrogar');

    // registra la devolucion de equipos de un prestamo
    Route::post('/prestamos/{id}/devolucion', [PrestamosController::class, 'devolver'])
        ->whereNumber('id')
        ->name('prestamos.devolver');

    // muestra los dispositivos reservados por usuario
    Route::get('/reportes/dispositivos-por-usuario', [ReporteController::class, 'index'])
        ->middleware('can:consultar-reportes')
        ->name('reportes.reservas-usuario');

    // muestra el calendario de disponibilidad
    Route::get('/calendario', [CalendarioController::class, 'index'])
        ->name('calendario.index');

});
