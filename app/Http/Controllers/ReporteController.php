<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    // consulta los dispositivos reservados por usuario
    public function index(Request $request)
    {
        // valida el plazo y el usuario seleccionados
        $datos = $request->validate([
            'fecha_inicio' => 'nullable|required_with:fecha_fin|date_format:Y-m-d',
            'fecha_fin' => 'nullable|required_with:fecha_inicio|date_format:Y-m-d|after_or_equal:fecha_inicio',
            'usuario_id' => 'nullable|integer|exists:usuarios,id',
        ], [
            'fecha_inicio.required_with' => 'Selecciona la fecha inicial.',
            'fecha_fin.required_with' => 'Selecciona la fecha final.',
            'fecha_fin.after_or_equal' => 'La fecha final debe ser igual o posterior a la inicial.',
        ]);

        // obtiene los valores para conservarlos en el formulario
        $fechaInicio = $datos['fecha_inicio'] ?? null;
        $fechaFin = $datos['fecha_fin'] ?? null;
        $usuarioId = $datos['usuario_id'] ?? null;

        // consulta los usuarios, incluyendo cuentas inactivas para conservar el historial
        $usuarios = DB::table('usuarios')
            ->select('id', 'nombre', 'correo')
            ->orderBy('nombre')
            ->get();

        // relaciona cada prestamo con el usuario y los equipos reservados
        $consulta = DB::table('prestamos')
            ->join('usuarios', 'prestamos.usuario_id', '=', 'usuarios.id')
            ->join('prestamo_detalle', 'prestamos.id', '=', 'prestamo_detalle.prestamo_id')
            ->join('equipos', 'prestamo_detalle.equipo_id', '=', 'equipos.id')
            ->select(
                'prestamos.id as prestamo_id',
                'usuarios.nombre as usuario',
                'usuarios.correo',
                'equipos.codigo',
                'equipos.nombre as equipo',
                'prestamos.fecha_inicio',
                'prestamos.fecha_fin',
                'prestamos.estado',
                'prestamo_detalle.fecha_devolucion'
            )
            ->where('prestamos.estado', '!=', 'cancelado');

        // limita el reporte a los prestamos que coinciden con el plazo
        if ($fechaInicio !== null && $fechaFin !== null) {

            $finExclusivo = Carbon::parse($fechaFin)
                ->addDay()
                ->startOfDay();

            $consulta->where('prestamos.fecha_inicio', '<', $finExclusivo)
                ->where('prestamos.fecha_fin', '>', Carbon::parse($fechaInicio)->startOfDay());
        }

        // si se selecciona un usuario, muestra solo sus prestamos
        if ($usuarioId !== null) {
            $consulta->where('prestamos.usuario_id', $usuarioId);
        }

        // ordena los registros y conserva los filtros al cambiar de pagina
        $resultados = $consulta->orderBy('prestamos.fecha_inicio', 'desc')
            ->orderBy('prestamos.id', 'desc')
            ->orderBy('equipos.id')
            ->paginate(10)
            ->withQueryString();

        return view('reportes.RprestamosUsuario', [
            'usuarios' => $usuarios,
            'resultados' => $resultados,
            'fechaInicio' => $fechaInicio,
            'fechaFin' => $fechaFin,
            'usuarioId' => $usuarioId,
        ]);
    }

    // consulta los dispositivos con mayor cantidad de solicitudes
    public function mayorUso(Request $request)
    {
        // valida el periodo seleccionado
        $datos = $request->validate([
            'fecha_inicio' => 'nullable|required_with:fecha_fin|date_format:Y-m-d',
            'fecha_fin' => 'nullable|required_with:fecha_inicio|date_format:Y-m-d|after_or_equal:fecha_inicio',
        ], [
            'fecha_inicio.required_with' => 'Selecciona la fecha inicial.',
            'fecha_fin.required_with' => 'Selecciona la fecha final.',
            'fecha_fin.after_or_equal' => 'La fecha final debe ser igual o posterior a la inicial.',
        ]);

        // obtiene las fechas seleccionadas
        $fechaInicio = $datos['fecha_inicio'] ?? null;
        $fechaFin = $datos['fecha_fin'] ?? null;

        // relaciona los equipos con sus categorias y prestamos
        $consulta = DB::table('equipos')
            ->join('categorias', 'equipos.categoria_id', '=', 'categorias.id')
            ->join('prestamo_detalle', 'equipos.id', '=', 'prestamo_detalle.equipo_id')
            ->join('prestamos', 'prestamo_detalle.prestamo_id', '=', 'prestamos.id')
            ->select(
                'equipos.id',
                'equipos.codigo',
                'equipos.nombre as equipo',
                'categorias.nombre as categoria'
            )

            // cuenta las solicitudes de cada equipo
            ->selectRaw('COUNT(DISTINCT prestamos.id) as total_solicitudes')

            // excluye los prestamos cancelados
            ->where('prestamos.estado', '!=', 'cancelado');

        // filtra los prestamos que coinciden con el periodo seleccionado
        if ($fechaInicio !== null && $fechaFin !== null) {

            // incluye el dia final completo
            $finExclusivo = Carbon::parse($fechaFin)
                ->addDay()
                ->startOfDay();

            $consulta->where('prestamos.fecha_inicio', '<', $finExclusivo)
                ->where('prestamos.fecha_fin', '>', Carbon::parse($fechaInicio)->startOfDay());
        }

        // agrupa las solicitudes por equipo
        $resultados = $consulta->groupBy(
                'equipos.id',
                'equipos.codigo',
                'equipos.nombre',
                'categorias.nombre'
            )

            // ordena de mayor a menor cantidad de solicitudes
            ->orderByDesc('total_solicitudes')

            // mantiene un orden estable cuando existen cantidades iguales
            ->orderBy('equipos.codigo')
            ->orderBy('equipos.id')

            // pagina los resultados y conserva los filtros
            ->paginate(10)
            ->withQueryString();

        // envia los resultados a la vista
        return view('reportes.RmayorUso', [
            'resultados' => $resultados,
            'fechaInicio' => $fechaInicio,
            'fechaFin' => $fechaFin,
        ]);
    }
}