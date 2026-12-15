<?php

namespace App\Http\Controllers;

use App\Models\Proveedor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Events\OperacionRealizada;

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
            $proveedorEditar = Proveedor::whereNull('eliminado_en')
                ->findOrFail($datos['editar']);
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

        // si el formulario pide actualizar, guarda los cambios
        if ($datos['accion'] === 'actualizar') {
            return $this->actualizar($request, $datos);
        }

        // crea el proveedor y registra la auditoria
        DB::transaction(function () use ($request, $datos) {

            $proveedor = Proveedor::create([
                'nombre' => $datos['nombre'],
                'contacto' => $datos['contacto'],
                'informacion_general' => $datos['informacion_general'] ?? null,
            ]);

            $despues = (object) $proveedor->refresh()->getAttributes();

            OperacionRealizada::dispatch(
                $request->user()->id,
                'crear',
                'proveedores',
                $proveedor->id,
                null,
                $despues
            );
        });

        return to_route('proveedores.index')
            ->with('status', 'Proveedor creado.');
    }

    // actualiza los campos del proveedor seleccionado
    private function actualizar(Request $request, array $datos)
    {
        $seleccion = $request->validate([
            'id' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request, $datos, $seleccion) {

            // busca y bloquea el proveedor
            $proveedor = Proveedor::whereKey($seleccion['id'])
                ->whereNull('eliminado_en')
                ->lockForUpdate()
                ->firstOrFail();

            // guarda los valores anteriores
            $antes = (object) $proveedor->getAttributes();

            // actualiza los datos
            $proveedor->update([
                'nombre' => $datos['nombre'],
                'contacto' => $datos['contacto'],
                'informacion_general' => $datos['informacion_general'] ?? null,
            ]);

            // obtiene los valores posteriores
            $despues = (object) $proveedor->refresh()->getAttributes();

            // registra la actualizacion
            OperacionRealizada::dispatch(
                $request->user()->id,
                'actualizar',
                'proveedores',
                $proveedor->id,
                $antes,
                $despues
            );
        });

        return to_route('proveedores.index')
            ->with('status', 'Proveedor actualizado.');
    }

    // guarda la fecha de baja y conserva el proveedor en la tabla
    private function desactivar(Request $request)
    {
        $datos = $request->validate([
            'id' => 'required|integer|min:1'
        ]);

        $desactivado = DB::transaction(function () use ($request, $datos) {

            // busca y bloquea el proveedor
            $proveedor = Proveedor::whereKey($datos['id'])
                ->whereNull('eliminado_en')
                ->lockForUpdate()
                ->first();

            // comprueba que el proveedor siga activo
            if ($proveedor === null) {
                return false;
            }

            // guarda los valores anteriores
            $antes = (object) $proveedor->getAttributes();

            // realiza la eliminacion logica
            $proveedor->eliminado_en = now();
            $proveedor->save();

            // obtiene los valores posteriores
            $despues = (object) $proveedor->refresh()->getAttributes();

            // registra la eliminacion
            OperacionRealizada::dispatch(
                $request->user()->id,
                'eliminar',
                'proveedores',
                $proveedor->id,
                $antes,
                $despues
            );

            return true;
        });

        if (!$desactivado) {
            return back()->withErrors([
                'id' => 'El proveedor no existe o ya está desactivado.'
            ]);
        }

        return to_route('proveedores.index')
            ->with('status', 'Proveedor desactivado.');
    }
}