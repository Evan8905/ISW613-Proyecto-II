<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsuarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('usuarios')->insert([
            [
                'rol_id' => 1, 
                'nombre'=> 'Evan', 
                'correo'=> 'evan@correoadmin.com', 
                'password_hash'=> '$2y$10$bF59mlTn2qqiWwnzHGXjTeRi.jketGcwJvSEizZq5EgCmPkZe/opG', 
                'estado'=> 1, 
                'intentos_fallidos'=> 0,
            ],

            [
                'rol_id' => 1, 
                'nombre'=> 'Derri', 
                'correo'=> 'Derri@correoadmin.com', 
                'password_hash'=> '$2y$10$bF59mlTn2qqiWwnzHGXjTeRi.jketGcwJvSEizZq5EgCmPkZe/opG', 
                'estado'=> 1, 
                'intentos_fallidos'=> 0,
            ],

        ]);
    }
}
