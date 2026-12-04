<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermisoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('permisos')->insert([
            ['clave' => 'usuarios.gestionar'],
            ['clave' => 'categorias.gestionar'],
            ['clave' => 'equipos.gestionar'],
            ['clave' => 'equipos.consultar'],
            ['clave' => 'prestamos.gestionar'],
            ['clave' => 'reportes.consultar'],
        ]);
    }
}
