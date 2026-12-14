<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CalendarioController extends Controller
{
    // muestra el calendario de disponibilidad
    public function index(Request $request)
    {
        // valida la fecha recibida por la direccion
        $datos = $request->validate([
            'fecha' => 'nullable|date_format:Y-m-d',
        ]);

        // usa la fecha recibida o la fecha actual
        $fecha = isset($datos['fecha'])
            ? Carbon::parse($datos['fecha'])
            : Carbon::today();

        // obtiene el primer dia de la semana
        $inicioSemana = $fecha->copy()->startOfWeek();

        // obtiene el ultimo dia de la semana
        $finSemana = $inicioSemana->copy()->endOfWeek();

        // envia las fechas a la vista
        return view('calendario.Calistado', [
            'inicioSemana' => $inicioSemana,
            'finSemana' => $finSemana,
        ]);
    }
}