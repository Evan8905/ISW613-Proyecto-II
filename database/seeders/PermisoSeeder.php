<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermisoSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('permisos')->insertOrIgnore([
            ['clave' => 'usuarios.gestionar'],
            ['clave' => 'categorias.gestionar'],
            ['clave' => 'equipos.gestionar'],
            ['clave' => 'equipos.consultar'],
            ['clave' => 'prestamos.gestionar'],
            ['clave' => 'reportes.consultar'],
            ['clave' => 'proveedores.gestionar'],
            ['clave' => 'calendario.consultar'],
            ['clave' => 'prestamos.consultar'],
        ]);
    }
}