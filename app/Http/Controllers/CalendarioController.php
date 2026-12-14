<?php

namespace App\Http\Controllers;
use Carbon\Carbon;
use App\Models\Equipo;
use App\Services\Disponibilidad;
use App\Models\Categoria;

use Illuminate\Http\Request;

class CalendarioController extends Controller
{
    // muestra el calendario de disponibilidad
    public function index(Request $request, Disponibilidad $disponibilidad)
    {
        // valida la fecha recibida por la direccion
        $datos = $request->validate([
            'fecha' => 'nullable|date_format:Y-m-d',
            'categoria_id' => 'nullable|integer|min:1',
        ]);

        // usa la fecha recibida o la fecha actual
        $fecha = isset($datos['fecha'])
            ? Carbon::parse($datos['fecha'])
            : Carbon::today();

        // obtiene el primer dia de la semana
        $inicioSemana = $fecha->copy()->startOfWeek();

        // obtiene el ultimo dia de la semana
        $finSemana = $inicioSemana->copy()->endOfWeek();

        // prepara los siete dias de la semana
        $dias = [];

        for ($numero = 0; $numero < 7; $numero++) {
            $dias[] = $inicioSemana->copy()->addDays($numero);
        }

        // obtiene la categoria seleccionada
        $categoriaId = $datos['categoria_id'] ?? null;

        // consulta las categorias que no estan eliminadas
        $categorias = Categoria::whereNull('eliminado_en')
            ->orderBy('nombre')
            ->get();

        // prepara la consulta de equipos
        $consultaEquipos = Equipo::orderBy('nombre');

        // filtra si se selecciono una categoria
        if ($categoriaId !== null) {
            $consultaEquipos->where('categoria_id', $categoriaId);
        }

        // obtiene los equipos
        $equipos = $consultaEquipos->get();

        // guarda la disponibilidad de cada equipo por dia
        $ocupados = [];

        // recorre los equipos
        foreach ($equipos as $equipo) {

            // recorre los dias de la semana
            foreach ($dias as $dia) {

                // prepara el inicio y el fin del dia
                $inicioDia = $dia->copy()->startOfDay();
                $finDia = $inicioDia->copy()->addDay();

                // usa la fecha como clave
                $fechaDia = $dia->format('Y-m-d');

                // marca los dias pasados como ocupados
                if ($dia->isBefore(Carbon::today())) {
                    $ocupados[$equipo->id][$fechaDia] = true;

                    // continua con el siguiente dia
                    continue;
                }

                // comprueba si hay un prestamo durante ese dia
                $ocupados[$equipo->id][$fechaDia] = $disponibilidad->estaOcupado(
                    $equipo->id,
                    $inicioDia->format('Y-m-d H:i:s'),
                    $finDia->format('Y-m-d H:i:s')
                );
            }
        }

        // envia las fechas a la vista
        return view('calendario.Calistado', [
            'inicioSemana' => $inicioSemana,
            'finSemana' => $finSemana,
            'dias' => $dias,
            'equipos' => $equipos,
            'ocupados' => $ocupados,
            'categorias' => $categorias,
            'categoriaId' => $categoriaId,
        ]);
    }
}