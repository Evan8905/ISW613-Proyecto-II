<?php

namespace App\Http\Controllers;

// Importación de los modelos
use App\Models\Equipo;
use App\Models\Categoria;
use Illuminate\Validation\Rule;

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

    /**
     * Registra un nuevo equipo en la base de datos.
     */
    public function store(Request $request)
    {
        // Validar los datos recibidos desde el formulario.
        $datos = $request->validate([
            'codigo' => 'required|string|max:50|unique:equipos,codigo',
            'nombre' => 'required|string|max:150',

            'categoria_id' => [
                'required',
                'integer',
                Rule::exists('categorias', 'id')
                    ->whereNull('eliminado_en'),
            ],

            'estado' => [
                'required',
                Rule::in(['Disponible', 'Prestado', 'Mantenimiento']),
            ],
        ]);

        // Registrar el equipo con los datos validados.
        Equipo::create($datos);

        // Regresar al listado con un mensaje de confirmación.
        return redirect()->route('equipos.index')
            ->with('status', 'Equipo registrado correctamente.');
    }

    /**
     * Actualiza los datos de un equipo existente.
     */
    public function update(Request $request, Equipo $equipo)
    {
        // Validar los datos recibidos desde el formulario.
        $datos = $request->validate([
            'codigo' => [
                'required',
                'string',
                'max:50',
                Rule::unique('equipos', 'codigo')->ignore($equipo->id),
            ],

            'nombre' => 'required|string|max:150',

            'categoria_id' => [
                'required',
                'integer',
                Rule::exists('categorias', 'id')
                    ->whereNull('eliminado_en'),
            ],

            'estado' => [
                'required',
                Rule::in(['Disponible', 'Prestado', 'Mantenimiento']),
            ],

            'version' => 'required|integer|min:1',
        ]);

        // Separar la versión utilizada para controlar la concurrencia.
        $version = $datos['version'];
        unset($datos['version']);

        // Actualizar únicamente si la versión del equipo no ha cambiado.
        $actualizado = Equipo::where('id', $equipo->id)
            ->where('version', $version)
            ->update(array_merge($datos, [
                'version' => $version + 1,
            ]));

        // Evitar sobrescribir modificaciones realizadas por otro usuario.
        if ($actualizado === 0) {
            return redirect()->route('equipos.index')
                ->withErrors([
                    'equipo' => 'El equipo fue modificado por otro usuario.',
                ]);
        }

        // Regresar al listado con un mensaje de confirmación.
        return redirect()->route('equipos.index')
            ->with('status', 'Equipo actualizado correctamente.');
    }

    /**
     * Elimina lógicamente un equipo.
     */
    public function destroy(Equipo $equipo)
    {
        // Realizar la eliminación lógica del equipo.
        $equipo->delete();

        // Regresar al listado con un mensaje de confirmación.
        return redirect()->route('equipos.index')
            ->with('status', 'Equipo eliminado correctamente.');
    }
}