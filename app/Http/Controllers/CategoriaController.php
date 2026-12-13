<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Services\Bitacora;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CategoriaController extends Controller
{
    private const CANTIDADES_PERMITIDAS = [5, 10, 20];

    // limite de la columna dias_max_prestamo en la base de datos
    private const MAX_DIAS_PRESTAMO = 2147483647;

    // comparte la bitacora con usuarios
    private Bitacora $bitacora;

    public function __construct(Bitacora $bitacora)
    {
        $this->bitacora = $bitacora;
    }

    public function index(Request $request)
    {
        $datos = $request->validate([
            'filtro' => 'nullable|string|max:100',
            'pagina' => 'nullable|integer|min:1',
            'editar' => 'nullable|integer|min:1',
            'cantidad_categorias' => 'nullable|integer|in:5,10,20',
        ]);

        $filtro = $datos['filtro'] ?? '';
        $cantidadesPermitidas = self::CANTIDADES_PERMITIDAS;
        $cantidad = null;
        if (isset($datos['cantidad_categorias'])) {
            $cantidad = (int) $datos['cantidad_categorias'];
        }
        $limite = $this->obtenerLimite($request, $cantidad);

        $pagina = (int) ($datos['pagina'] ?? 1);
        if ($cantidad !== null) {
            $pagina = 1;
        }

        $consulta = Categoria::whereNull('eliminado_en')
            ->whereLike('nombre', '%' . $filtro . '%')
            ->orderBy('id');

        $totalCategorias = $consulta->count();
        $totalPaginas = max(1, (int) ceil($totalCategorias / $limite));

        if ($pagina > $totalPaginas) {
            $pagina = $totalPaginas;
        }
        $Categorias = $consulta->forPage($pagina, $limite)->get();

        // muestra el formulario cuando se pulsa nueva categoria
        $mostrar = $request->query('nuevo') === '1';

        // esto es nuevo, busca por id la categoria activa seleccionada en la tabla
        $categoriaEditar = null;
        if (isset($datos['editar'])) {
            $categoriaEditar = Categoria::whereNull('eliminado_en')->findOrFail($datos['editar']);
        }

        return view('categorias.Clistado', compact(
            'Categorias',
            'filtro',
            'cantidadesPermitidas',
            'limite',
            'pagina',
            'totalPaginas',
            'mostrar',
            'categoriaEditar'
        ));
    }

    // guarda la cantidad elegida o recupera la que ya estaba guardada
    private function obtenerLimite(Request $request, ?int $cantidad): int
    {
        if ($cantidad !== null) {
            Cookie::queue('cantidad_categorias', (string) $cantidad, 43200);

            return $cantidad;
        }

        $limite = (int) $request->cookie('cantidad_categorias', 10);

        if (!in_array($limite, self::CANTIDADES_PERMITIDAS, true)) {
            return 10;
        }

        return $limite;
    }

    // usa el mismo post y campo accion que el crud de usuarios
    public function procesar(Request $request)
    {
        $datos = $request->validate([
            'accion' => 'required|in:crear,actualizar,eliminar',
        ]);

        $accion = $datos['accion'];

        if ($accion === 'crear') {
            return $this->crear($request);
        }

        $seleccion = $request->validate(['id' => 'required|integer|min:1']);

        $id = (int) $seleccion['id'];

        if ($accion === 'actualizar') {
            return $this->actualizar($request, $id);
        }

        return $this->eliminar($request, $id);
    }

    // valida los campos, al editar permite conservar el mismo nombre
    private function validarCategoria(Request $request, ?int $id = null): array
    {
        $nombreUnico = Rule::unique('categorias', 'nombre');

        if ($id !== null) {
            $nombreUnico->ignore($id);
        }

        return $request->validate([
            'nombre' => ['required', 'string', 'max:50', $nombreUnico],
            'dias_max_prestamo' => 'required|integer|min:1|max:' . self::MAX_DIAS_PRESTAMO,
        ]);
    }

    private function crear(Request $request)
    {
        $datos = $this->validarCategoria($request);

        // esto es nuevo, el alta y la bitacora se guardan en la misma transaccion
        $datos['eliminado_en'] = null;

        try {
            DB::transaction(function () use ($request, $datos) {
                $categoria = Categoria::create($datos);

                $this->registrarCambio($request, 'crear', $categoria);
            });
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['nombre' => 'Ese nombre ya está registrado.']);
        }

        return to_route('categorias.index')->with('status', 'Categoría creada.');
    }

    // esto es nuevo, actualiza solo una categoria activa y registra el antes y el despues
    private function actualizar(Request $request, int $id)
    {
        $datos = $this->validarCategoria($request, $id);

        try {
            DB::transaction(function () use ($request, $id, $datos) {
                $categoria = Categoria::whereNull('eliminado_en')->lockForUpdate()->findOrFail($id);
                $antes = (object) $categoria->getAttributes();
                $categoria->update($datos);

                $this->registrarCambio($request, 'actualizar', $categoria, $antes);
            });
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['nombre' => 'Ese nombre ya está registrado.']);
        }

        return to_route('categorias.index')->with('status', 'Categoría actualizada.');
    }

    // esto es nuevo, desactiva la categoria guardando la fecha y conserva el registro
    private function eliminar(Request $request, int $id)
    {
        DB::transaction(function () use ($request, $id) {
            $categoria = Categoria::whereNull('eliminado_en')->lockForUpdate()->find($id);

            if ($categoria === null) {
                throw ValidationException::withMessages(['id' => 'La categoría ya no está activa.']);
            }

            $antes = (object) $categoria->getAttributes();
            $categoria->update(['eliminado_en' => now()->toDateTimeString()]);

            $this->registrarCambio($request, 'eliminar', $categoria, $antes);
        });

        return to_route('categorias.index')->with('status', 'Categoría desactivada.');
    }

    // envia los datos de la categoria a la bitacora compartida
    private function registrarCambio(Request $request, string $accion, Categoria $categoria, ?object $antes = null): void
    {
        $usuario = $request->user();
        $despues = (object) $categoria->getAttributes();

        $this->bitacora->registrar($usuario->id, $accion, 'categorias', $categoria->id, $antes, $despues);
    }
}
