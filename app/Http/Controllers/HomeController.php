<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // usa el id guardado en la sesion de laravel
        $usuario = $request->user();

        if ($usuario === null) {
            return view('home', ['rolActual' => null]);
        }

        // consulta el rol vigente para que un cambio de rol se refleje en el inicio
        $rolActual = $this->obtenerRolActual((int) $usuario->id);

        if ($rolActual === false) {
            abort(403, 'Acceso denegado');
        }

        return view('home', ['rolActual' => $rolActual]);
    }

    // devuelve el rol de una cuenta activa, falso si no existe o esta inactiva
    private function obtenerRolActual(int $id): int|false
    {
        $rol = DB::scalar(
            'SELECT rol_id FROM usuarios WHERE id = ? AND estado = 1',
            [$id]
        );

        return $rol === null ? false : (int) $rol;
    }
}
