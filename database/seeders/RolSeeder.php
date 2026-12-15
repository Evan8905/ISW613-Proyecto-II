<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolSeeder extends Seeder
{
    /**
     * Registra los roles del sistema.
     */
    public function run(): void
    {
        DB::table('roles')->insertOrIgnore([
            ['nombre' => 'Administrador'],
            ['nombre' => 'Operador'],
            ['nombre' => 'Profesor'],
        ]);
    }
}