<?php

namespace App\Http\Controllers;

use App\Models\Prestamos;
use App\Models\User;
use App\Models\Equipo;
use Illuminate\Http\Request;

class PrestamosController extends Controller
{
    // consulta los prestamos, usuarios y equipos para la vista
    public function index()
    {
        $prestamos = Prestamos::orderBy('id')->get();

        $usuarios = User::where('estado', 1)
            ->orderBy('nombre')
            ->get();

        // consulta los equipos que no estan eliminados
        $equipos = Equipo::whereNull('eliminado_en')
            ->orderBy('nombre')
            ->get();

        return view('prestamos.Prlistado', [
            'prestamos' => $prestamos,
            'usuarios' => $usuarios,
            'operadores' => $usuarios,
            'equipos' => $equipos
        ]);
    }
}