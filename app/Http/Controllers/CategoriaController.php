<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Validation\Rule;

class CategoriaController extends Controller
{
    public function index(Request $request)
    {
        $datos = $request->validate([
            'filtro' => 'nullable|string|max:100',
            'pagina' => 'nullable|integer|min:1',
            'cantidad_categorias' => 'nullable|integer|in:5,10,20',
        ]);

        $filtro = $datos['filtro'] ?? '';
        $cantidadesPermitidas = [5, 10, 20];
        $limite = (int) $request->cookie('cantidad_categorias', 10);

        if (!in_array($limite, $cantidadesPermitidas, true)) {
            $limite = 10;
        }

        $pagina = (int) ($datos['pagina'] ?? 1);
        if (isset($datos['cantidad_categorias'])) {
            $limite = (int) $datos['cantidad_categorias'];
            Cookie::queue('cantidad_categorias', (string) $limite, 43200);
            $pagina = 1;
        }

        $consulta = Categoria::whereNull('eliminado_en')
            ->whereLike('nombre', '%' . $filtro . '%')->orderBy('id');

        $totalPaginas = max(1, (int) ceil($consulta->count() / $limite));
        $pagina = min($pagina, $totalPaginas);
        $Categorias = $consulta->forPage($pagina, $limite)->get();

        // muestra el formulario cuando se pulsa nueva categoria
        $mostrar = $request->query('nuevo') === '1';

        return view('categorias', compact(
            'Categorias',
            'filtro',
            'cantidadesPermitidas',
            'limite',
            'pagina',
            'totalPaginas',
            'mostrar'
        ));
    }

    // valida los datos y guarda una categoria activa
    public function procesar(Request $request)
    {
        $datos = $request->validate([
            'accion' => 'required|in:crear',
            'nombre' => 'required|string|max:50|unique:categorias,nombre',
            'dias_max_prestamo' => 'required|integer|min:1|max:2147483647',
        ]);

        Categoria::create([
            'nombre' => $datos['nombre'],
            'dias_max_prestamo' => $datos['dias_max_prestamo'],
            'eliminado_en' => null,
        ]);

        return to_route('categorias.index')->with('status', 'Categoría creada.');
    }



}
