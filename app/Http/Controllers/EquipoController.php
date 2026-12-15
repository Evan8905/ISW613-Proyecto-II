<?php

namespace App\Http\Controllers;

// Importación de los modelos
use App\Models\Equipo;
use App\Models\Categoria;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Cookie;
use App\Services\EquipoImagenService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Events\OperacionRealizada;

// Permite recibir los datos de las solicitudes HTTP
use Illuminate\Http\Request;

class EquipoController extends Controller
{
    // Servicio encargado de gestionar las imagenes de los equipos.
    public function __construct(
        private EquipoImagenService $equipoImagenService
    ) {
    }

    // Campos del equipo que serán registrados en bitácora.
    private const CAMPOS = [
        'id',
        'categoria_id',
        'codigo',
        'nombre',
        'estado',
        'version',
        'eliminado_en',
    ];

        /**
         * Muestra el listado de equipos con búsqueda,
         * filtro por categoría y paginación.
         */
    public function index(Request $request)
    {
            // Validar los parámetros recibidos desde el listado.
            $datos = $request->validate([
                'buscar' => 'nullable|string|max:150',
                'categoria_id' => [
                    'nullable',
                    'integer',
                    Rule::exists('categorias', 'id')
                        ->whereNull('eliminado_en'),
                ],
                'cantidad_equipos' => 'nullable|integer|in:5,10,20',
                'page' => 'nullable|integer|min:1',
            ]);

            // Obtener los filtros seleccionados.
            $buscar = $datos['buscar'] ?? '';
            $categoriaId = $datos['categoria_id'] ?? null;
            // Recuperar la cantidad de registros guardada en la cookie.
            $cantidad = (int) $request->cookie('cantidad_equipos', 10);

            // Validar que la preferencia contenga un valor permitido.
            if (!in_array($cantidad, [5, 10, 20], true)) {
                $cantidad = 10;
            }

            // Guardar la cantidad seleccionada durante 30 días.
            if (isset($datos['cantidad_equipos'])) {
                $cantidad = (int) $datos['cantidad_equipos'];

                Cookie::queue('cantidad_equipos', (string) $cantidad, 60 * 24 * 30);
            }

            // Preparar la consulta de equipos.
            $consulta = Equipo::with(['categoria', 'imagenes']);

            // Buscar equipos por código o nombre.
            if ($buscar !== '') {
                $consulta->where(function ($query) use ($buscar) {
                    $query->where('codigo', 'like', '%' . $buscar . '%')
                        ->orWhere('nombre', 'like', '%' . $buscar . '%');
                });
            }

            // Filtrar por la categoría seleccionada.
            if ($categoriaId !== null) {
                $consulta->where('categoria_id', $categoriaId);
            }

            // Ordenar y paginar los resultados conservando los filtros.
            $equipos = $consulta
                ->orderBy('nombre')
                ->orderBy('id')
                ->paginate($cantidad)
                ->appends($datos);

            // Consultar las categorías que no han sido eliminadas.
            $categorias = Categoria::whereNull('eliminado_en')
                ->orderBy('nombre')
                ->get();

            // Enviar los resultados y filtros a la vista.
            return view('equipos.listado', compact(
                'equipos',
                'categorias',
                'buscar',
                'categoriaId',
                'cantidad'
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
            'imagenes'=> 'nullable|array|max:10',
            'imagenes.*'=> 'required|image|mimes:jpg,jpeg,png,webp|max:5120'
        ], $this->mensajesValidacion());

        // Separar las imágenes de los datos del equipo.
        $imagenes = $datos['imagenes'] ?? [];
        unset($datos['imagenes']);

        // Conservar las rutas de las imágenes nuevas.
            $rutasGuardadas = [];

            try {

                // Registrar el equipo y su auditoría dentro de una transacción.
                DB::transaction(function () use (
                    $request, $datos, $imagenes, &$rutasGuardadas
                ) {

                    // Registrar el equipo con los datos validados.
                    $equipo = Equipo::create($datos);

                    // Guardar las imágenes y recuperar sus rutas.
                    $rutasGuardadas = $this->equipoImagenService
                        ->guardar($equipo, $imagenes);

                    // Consultar los valores definitivos del equipo registrado.
                    $despues = DB::table('equipos')
                        ->where('id', $equipo->id)
                        ->first(self::CAMPOS);

                    // Registrar la creación del equipo en bitácora.
                    OperacionRealizada::dispatch(
                        $request->user()->id,
                        'crear',
                        'equipos',
                        $equipo->id,
                        null,
                        $despues
                    );
                });

            } catch (\Throwable $e) {

                // Eliminar las imágenes nuevas si falla la transacción.
                try {
                    $this->equipoImagenService->eliminar($rutasGuardadas);
                } catch (\Throwable $errorLimpieza) {
                    report($errorLimpieza);
                }

                throw $e;
            }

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
            'imagenes' => 'nullable|array|max:10',
            'imagenes.*' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'imagenes_eliminar' => 'nullable|array|max:10',
            'imagenes_eliminar.*' => 'required|integer|distinct',
        ], $this->mensajesValidacion());

        // Separar la versión utilizada para controlar la concurrencia.
        $version = $datos['version'];
        unset($datos['version']);

        // Separar las nuevas imágenes de los datos del equipo.
        $imagenes = $datos['imagenes'] ?? [];
        unset($datos['imagenes']);

        // Separar las imágenes seleccionadas para eliminar.
        $imagenesEliminar = $datos['imagenes_eliminar'] ?? [];
        unset($datos['imagenes_eliminar']);

        // Rutas de las imágenes que serán eliminadas.
        $rutasEliminar = [];
        $rutasGuardadas = [];

        // Actualizar el equipo y registrar la auditoría en una transacción.
        try {
            $actualizado = DB::transaction(function () use (
                $request, $equipo, $datos, $version, $imagenes,
                $imagenesEliminar, &$rutasEliminar, &$rutasGuardadas
            ) {

            // Obtener y bloquear los valores anteriores del equipo.
            $antes = DB::table('equipos')
                ->where('id', $equipo->id)
                ->whereNull('eliminado_en')
                ->lockForUpdate()
                ->first(self::CAMPOS);

            // Verificar que el equipo exista y conserve su versión.
            if ($antes === null || (int) $antes->version !== (int) $version) {
                return 0;
            }

            // Actualizar el equipo e incrementar su versión.
            $resultado = Equipo::where('id', $equipo->id)
                ->where('version', $version)
                ->update(array_merge($datos, [
                    'version' => $version + 1,
                ]));

            if ($resultado === 0) {
                return 0;
            }

            // Consultar las imágenes seleccionadas para eliminar.
            $seleccionadas = $equipo->imagenes()
                ->whereIn('id', $imagenesEliminar)
                ->get();

            // Verificar que todas las imágenes pertenezcan al equipo.
            if ($seleccionadas->count() !== count($imagenesEliminar)) {
                throw ValidationException::withMessages([
                    'imagenes_eliminar' => 'Las imágenes seleccionadas no son válidas.',
                ]);
            }

            // Conservar las rutas para eliminar los archivos físicos.
            $rutasEliminar = $seleccionadas->pluck('ruta')->all();

            // Eliminar los registros de las imágenes.
            $equipo->imagenes()
                ->whereIn('id', $imagenesEliminar)
                ->delete();

            // Validar la cantidad total de imágenes del equipo.
            if ($equipo->imagenes()->count() + count($imagenes) > 10) {
                throw ValidationException::withMessages([
                    'imagenes' => 'El equipo no puede tener más de 10 imágenes.',
                ]);
            }

            // Almacenar las nuevas imágenes del equipo.
            $rutasGuardadas = $this->equipoImagenService
                ->guardar($equipo, $imagenes);

            // Obtener los valores posteriores a la actualización.
            $despues = DB::table('equipos')
                ->where('id', $equipo->id)
                ->first(self::CAMPOS);

            // Registrar la actualización en bitácora.
            OperacionRealizada::dispatch(
                $request->user()->id,
                'actualizar',
                'equipos',
                $equipo->id,
                $antes,
                $despues
            );

        return $resultado;
        });

    } catch (\Throwable $e) {

        // Eliminar únicamente las imágenes nuevas si falla la transacción.
        try {
            $this->equipoImagenService->eliminar($rutasGuardadas);
        } catch (\Throwable $errorLimpieza) {
            report($errorLimpieza);
        }

        throw $e;
    }

        // Evitar sobrescribir modificaciones realizadas por otro usuario.
        if ($actualizado === 0) {
            return redirect()->route('equipos.index')
                ->withErrors([
                    'equipo' => 'El equipo fue modificado por otro usuario.',
                ]);
        }

        // Eliminar los archivos físicos después de confirmar la transacción.
        try {
            $this->equipoImagenService->eliminar($rutasEliminar);
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('equipos.index')
                ->withErrors([
                    'imagenes' => 'El equipo fue actualizado, pero ocurrió un error al eliminar los archivos físicos.',
                ]);
        }

        // Regresar al listado con un mensaje de confirmación.
        return redirect()->route('equipos.index')
            ->with('status', 'Equipo actualizado correctamente.');
    }

    /**
     * Elimina lógicamente un equipo y registra la auditoría.
     */
    public function destroy(Request $request, Equipo $equipo)
    {
        DB::transaction(function () use ($request, $equipo) {

            // Obtener y bloquear los valores anteriores del equipo.
            $antes = DB::table('equipos')
                ->where('id', $equipo->id)
                ->whereNull('eliminado_en')
                ->lockForUpdate()
                ->first(self::CAMPOS);

            // Verificar que el equipo no haya sido eliminado.
            abort_if($antes === null, 404);

            // Verificar si el equipo está asociado a préstamos activos.
            $tienePrestamosActivos = DB::table('prestamo_detalle')
                ->join('prestamos', 'prestamos.id', '=', 'prestamo_detalle.prestamo_id')
                ->where('prestamo_detalle.equipo_id', $equipo->id)
                ->whereIn('prestamos.estado', [
                    'solicitado',
                    'aprobado',
                    'entregado',
                ])
                ->exists();

            // Impedir la eliminación de equipos con préstamos activos.
            if ($tienePrestamosActivos) {
                throw ValidationException::withMessages([
                    'equipo' => 'No se puede eliminar el equipo porque tiene préstamos activos.',
                ]);
            }

            // Realizar la eliminación lógica del equipo.
            $equipo->delete();

            // Obtener los valores posteriores a la eliminación.
            $despues = DB::table('equipos')
                ->where('id', $equipo->id)
                ->first(self::CAMPOS);

            // Registrar la eliminación en bitácora.
            OperacionRealizada::dispatch(
                $request->user()->id,
                'eliminar',
                'equipos',
                $equipo->id,
                $antes,
                $despues
            );
        });

        // Regresar al listado con un mensaje de confirmación.
        return redirect()->route('equipos.index')
            ->with('status', 'Equipo eliminado correctamente.');
    }

    /**
     * Mensajes personalizados para las validaciones de equipos.
     */
    private function mensajesValidacion(): array
    {
        return [
            'codigo.required' => 'El código del equipo es obligatorio.',
            'codigo.string' => 'El código debe ser una cadena de texto.',
            'codigo.max' => 'El código no puede superar los 50 caracteres.',
            'codigo.unique' => 'El código del equipo ya existe.',

            'nombre.required' => 'El nombre del equipo es obligatorio.',
            'nombre.string' => 'El nombre debe ser una cadena de texto.',
            'nombre.max' => 'El nombre no puede superar los 150 caracteres.',

            'categoria_id.required' => 'Debe seleccionar una categoría.',
            'categoria_id.integer' => 'La categoría seleccionada no es válida.',
            'categoria_id.exists' => 'La categoría seleccionada no existe o fue eliminada.',

            'estado.required' => 'Debe seleccionar un estado.',
            'estado.in' => 'El estado seleccionado no es válido.',

            'version.required' => 'No se recibió la versión del equipo.',
            'version.integer' => 'La versión del equipo no es válida.',
            'version.min' => 'La versión del equipo no es válida.',

            // Validaciones de imágenes.
            'imagenes.array' => 'Las imágenes deben enviarse como una lista.',
            'imagenes.max' => 'Puede seleccionar un máximo de 10 imágenes.',

            'imagenes.*.required' => 'Debe seleccionar una imagen válida.',
            'imagenes.*.image' => 'El archivo seleccionado debe ser una imagen.',
            'imagenes.*.mimes' => 'Solo se permiten imágenes JPG, JPEG, PNG y WEBP.',
            'imagenes.*.max' => 'Cada imagen puede pesar un máximo de 5 MB.',
            'imagenes.*.uploaded' => 'No se pudo cargar la imagen seleccionada.',

            // Validaciones de eliminación de imágenes.
            'imagenes_eliminar.array' => 'La selección de imágenes no es válida.',
            'imagenes_eliminar.max' => 'No puede seleccionar más de 10 imágenes.',
            'imagenes_eliminar.*.required' => 'Debe indicar la imagen que desea eliminar.',
            'imagenes_eliminar.*.integer' => 'El identificador de la imagen no es válido.',
            'imagenes_eliminar.*.distinct' => 'No puede seleccionar la misma imagen varias veces.',
        ];
    }
}