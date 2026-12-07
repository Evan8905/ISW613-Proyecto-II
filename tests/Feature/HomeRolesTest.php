<?php

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

test('el inicio como invitado no muestra tarjetas de modulos', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Inicia sesión para ver tus módulos.')
        ->assertDontSee('Consultar los usuarios')
        ->assertDontSee('Consultar los préstamos');
});

test('el inicio consulta el rol vigente y muestra solo sus modulos', function () {
    Schema::create('usuarios', function (Blueprint $tabla) {
        $tabla->id();
        $tabla->integer('rol_id');
        $tabla->boolean('estado');
    });

    DB::table('usuarios')->insert(['id' => 1, 'rol_id' => 1, 'estado' => true]);
    $this->actingAs(User::findOrFail(1));

    $this->get('/')
        ->assertOk()
        ->assertSee('Consultar los usuarios')
        ->assertSee('Consultar las categorías')
        ->assertSee('Consultar los equipos')
        ->assertSee('Consultar los reportes')
        ->assertDontSee('Consultar los préstamos');

    DB::table('usuarios')->where('id', 1)->update(['rol_id' => 2]);

    $this->get('/')
        ->assertOk()
        ->assertSee('Consultar los equipos')
        ->assertSee('Consultar los préstamos')
        ->assertDontSee('Consultar los usuarios')
        ->assertDontSee('Consultar las categorías')
        ->assertDontSee('Consultar los reportes');

    DB::table('usuarios')->where('id', 1)->update(['rol_id' => 3]);
    $this->get('/')->assertOk()->assertSee('No tiene permisos asignados.');

    DB::table('usuarios')->where('id', 1)->update(['estado' => false]);
    $this->get('/')->assertForbidden();
});
