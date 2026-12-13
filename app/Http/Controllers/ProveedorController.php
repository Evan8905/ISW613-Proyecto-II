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
            'editar' => 'nullable|integer|min:1',
            'filtro' => 'nullable|string|max:150',
            'cantidad_proveedores' => 'nullable|integer|in:5,10,20'
        ]);

        $filtro = $datos['filtro'] ?? '';
        $cantidadesPermitidas = [5, 10, 20];
        $limite = (int) ($datos['cantidad_proveedores'] ?? 10);

        $Proveedores = Proveedor::whereNull('eliminado_en')
            ->whereLike('nombre', '%' . $filtro . '%')
            ->orderBy('id')
            ->paginate($limite)
            ->withQueryString();

        $mostrar = $request->query('nuevo') === '1';
        $proveedorEditar = null;
        // busca el proveedor seleccionado en la tabla
        if (isset($datos['editar'])) {
            $proveedorEditar = Proveedor::whereNull('eliminado_en')->findOrFail($datos['editar']);
        }

        return view('proveedores.Plistado', compact(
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
        // la baja solo necesita el id del proveedor
        if ($request->input('accion') === 'eliminar') {
            return $this->desactivar($request);
        }

        $datos = $request->validate([
            'accion' => 'required|in:crear,actualizar',
            'nombre' => 'required|string|max:150',
            'contacto' => 'required|string|max:255',
            'informacion_general' => 'nullable|string',
        ]);

        // si el formulario pide actualizar, guarda los cambios y vuelve al listado
        if ($datos['accion'] === 'actualizar') {
            return $this->actualizar($request, $datos);
        }


        Proveedor::create([
            'nombre' => $datos['nombre'],
            'contacto' => $datos['contacto'],
            'informacion_general' => $datos['informacion_general'] ?? null,
        ]);

        return to_route('proveedores.index')->with('status', 'Proveedor creado.');
    }

    // actualiza los campos del proveedor seleccionado
    private function actualizar(Request $request, array $datos)
    {
        $seleccion = $request->validate([
            'id' => 'required|integer|min:1',
        ]);

        $consulta = Proveedor::whereKey($seleccion['id'])->whereNull('eliminado_en');

        $cambio = $consulta->update([
            'nombre' => $datos['nombre'],
            'contacto' => $datos['contacto'],
            'informacion_general' => $datos['informacion_general'] ?? null,
        ]);

        // si no cambio ningun dato, comprueba que el proveedor siga activo
        if ($cambio === 0) {
            $consulta->firstOrFail();
        }

        return to_route('proveedores.index')
            ->with('status', 'Proveedor actualizado.');
    }

    // guarda la fecha de baja y conserva el proveedor en la tabla
    private function desactivar(Request $request)
    {
        $datos = $request->validate(['id' => 'required|integer|min:1']);
        $cambio = Proveedor::whereKey($datos['id'])
            ->whereNull('eliminado_en')
            ->update(['eliminado_en' => now()]);

        if ($cambio === 0) {
            return back()->withErrors(['id' => 'El proveedor no existe o ya está desactivado.']);
        }

        return to_route('proveedores.index')->with('status', 'Proveedor desactivado.');
    }
}