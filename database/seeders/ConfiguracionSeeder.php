<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ConfiguracionSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('configuracion')->insertOrIgnore([
            [
                'clave' => 'prorroga_max_dias',
                'valor' => 7,
            ],
            [
                'clave' => 'anticipacion_min_horas',
                'valor' => 4,
            ],
        ]);
    }
}