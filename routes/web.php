<?php

use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// laravel evalua este permiso antes de entrar a cualquiera de las cuatro acciones
Route::middleware('can:gestionar-usuarios')->group(function () {
    // get lista usuarios, post recibe la accion del formulario
    Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');
    Route::post('/usuarios', [UsuarioController::class, 'procesar'])->name('usuarios.procesar');
});
