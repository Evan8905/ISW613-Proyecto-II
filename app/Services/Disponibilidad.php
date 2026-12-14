<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class Disponibilidad
{
    // comprueba si un equipo esta ocupado en un periodo
    public function estaOcupado(int $equipoId, string $inicio, string $fin): bool
    {
        // busca prestamos que incluyan el equipo
        return DB::table('prestamos')

            // relaciona cada prestamo con sus equipos
            ->join(
                'prestamo_detalle',
                'prestamos.id',
                '=',
                'prestamo_detalle.prestamo_id'
            )

            // busca el equipo que queremos consultar
            ->where('prestamo_detalle.equipo_id', $equipoId)

            // solo considera los equipos que no han sido devueltos
            ->whereNull('prestamo_detalle.fecha_devolucion')

            // considera los prestamos que ocupan el equipo
            ->whereIn('prestamos.estado', [
                'solicitado',
                'aprobado',
                'entregado',
            ])

            // comprueba si las fechas se traslapan
            ->where('prestamos.fecha_inicio', '<', $fin)
            ->where('prestamos.fecha_fin', '>', $inicio)

            // devuelve verdadero si encuentra un prestamo
            ->exists();
    }
}