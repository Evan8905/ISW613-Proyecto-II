<?php

namespace App\Http\Controllers;

use App\Models\Proveedor;
use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    // consulta el listado y decide si se muestra el formulario
    public function index(Request $request)
    {
        $datos = $request->validate([
            'filtro' => 'nullable|string|max:150',
            'cantidad_proveedores' => 'nullable|integer|in:5,10,20',
        ]);

        $filtro = $datos['filtro'] ?? '';
        $cantidadesPermitidas = [5, 10, 20];
        $limite = (int) ($datos['cantidad_proveedores'] ?? 10);

        $Proveedores = Proveedor::whereLike('nombre', '%' . $filtro . '%')
            ->orderBy('id')
            ->paginate($limite)
            ->withQueryString();

        $mostrar = $request->query('nuevo') === '1';
        $proveedorEditar = null;

        return view('proveedores', compact(
            'Proveedores',
            'filtro',
            'cantidadesPermitidas',
            'limite',
            'mostrar',
            'proveedorEditar'
        ));
    }

    // valida el formulario y guarda el proveedor
    public function procesar(Request $request)
    {
        $datos = $request->validate([
            'accion' => 'required|in:crear',
            'nombre' => 'required|string|max:150',
            'contacto' => 'required|string|max:255',
            'informacion_general' => 'nullable|string',
        ]);

        Proveedor::create([
            'nombre' => $datos['nombre'],
            'contacto' => $datos['contacto'],
            'informacion_general' => $datos['informacion_general'] ?? null,
        ]);

        return to_route('proveedores.index')->with('status', 'Proveedor creado.');
    }
}