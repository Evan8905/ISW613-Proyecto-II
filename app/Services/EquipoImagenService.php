<?php

namespace App\Services;

use App\Models\Equipo;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class EquipoImagenService 
{
    /**
     * Metodo para guardar las imagenes de los equipos.
     */
    public function guardar(Equipo $equipo, array $imagenes): void
    {
        $rutasGuardadas = [];
        try{
            foreach ($imagenes as $imagen) {
                $path = $imagen->store('equipos/'.$equipo->id, 'local');
                if ($path === false) {
                    throw new RuntimeException('No se pudo almacenar la imagen del equipo');
                }
                $rutasGuardadas[] = $path;
                $equipo->imagenes()->create([
                    'ruta' => $path,
                ]);
            }
        } catch (\Throwable $e) {
            Storage::disk('local')->delete($rutasGuardadas);
            throw $e;
        }
    }
}