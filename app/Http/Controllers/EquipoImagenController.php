<?php

namespace App\Http\Controllers;

use App\Models\EquipoImagen;
use Illuminate\Support\Facades\Storage;

class EquipoImagenController extends Controller
{
    /**
     * Muestra una imagen almacenada de forma privada.
     */
    public function show(EquipoImagen $imagen)
    {
        // Verificar que el equipo asociado se encuentre activo.
        abort_if($imagen->equipo === null, 404);

        // Verificar que el archivo exista.
        abort_unless(
            Storage::disk('local')->exists($imagen->ruta),
            404
        );

        // Devolver la imagen al navegador.
        return Storage::disk('local')->response($imagen->ruta);
    }
}