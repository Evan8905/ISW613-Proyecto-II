<?php

namespace App\Http\Controllers;

// Importación de los modelos
use App\Models\Equipo;
use App\Models\Categoria;

// Permite recibir los datos de las solicitudes HTTP
use Illuminate\Http\Request;

class EquipoController extends Controller
{
    /**
     * Muestra el listado de equipos y las categorías disponibles.
     */
    public function index(Request $request)
    {
        // Consultar los equipos con sus categorías e imágenes.
        // SoftDeletes excluye automáticamente los equipos eliminados.
        $equipos = Equipo::with(['categoria', 'imagenes'])
            ->orderBy('nombre')
            ->paginate(10);

        // Consultar únicamente las categorías que no han sido eliminadas.
        $categorias = Categoria::whereNull('eliminado_en')
            ->orderBy('nombre')
            ->get();

        // Retornar la vista del listado y enviar los datos consultados.
        return view('equipos.listado', compact(
            'equipos',
            'categorias'
        ));
    }
}