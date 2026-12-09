<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Obtiene el usuario autenticado
        $usuario = $request->user();

        if ($usuario === null) {
            return redirect()->route('login');
        }

        // Consulta el rol vigente del usuario
        $rolActual = $this->obtenerRolActual((int) $usuario->id);

        if ($rolActual === false) {
            abort(403, 'Acceso denegado');
        }

        return view('dashboard', ['rolActual' => $rolActual]);
    }

    // Devuelve el rol de una cuenta activa
    private function obtenerRolActual(int $id): int|false
    {
        $rol = DB::scalar(
            'SELECT rol_id FROM usuarios WHERE id = ? AND estado = 1',
            [$id]
        );

        return $rol === null ? false : (int) $rol;
    }
}