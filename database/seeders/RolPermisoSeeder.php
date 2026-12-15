<?php

namespace Database\Seeders;

use App\Models\Rol;
use App\Models\Permiso;
use Illuminate\Database\Seeder;

class RolPermisoSeeder extends Seeder
{
    public function run(): void
    {
        $administrador = Rol::where('nombre', 'Administrador')
            ->firstOrFail();

        $operador = Rol::where('nombre', 'Operador')
            ->firstOrFail();

        $profesor = Rol::where('nombre', 'Profesor')
            ->firstOrFail();

        // Permisos del administrador.
        $administrador->permisos()->sync(
            Permiso::whereIn('clave', [
                'usuarios.gestionar',
                'categorias.gestionar',
                'equipos.gestionar',
                'equipos.consultar',
                'prestamos.consultar',
                'reportes.consultar',
                'proveedores.gestionar',
                'calendario.consultar',
            ])->pluck('id')->all()
        );

        // Permisos del operador.
        $operador->permisos()->sync(
            Permiso::whereIn('clave', [
                'equipos.consultar',
                'prestamos.gestionar',
                'prestamos.consultar',
                'calendario.consultar',
            ])->pluck('id')->all()
        );

        // Permisos del profesor.
        $profesor->permisos()->sync(
            Permiso::whereIn('clave', [
                'calendario.consultar',
            ])->pluck('id')->all()
        );
    }
}