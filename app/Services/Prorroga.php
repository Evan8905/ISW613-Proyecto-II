<?php

namespace App\Services;

use App\Models\Prestamos;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use App\Events\OperacionRealizada;

class Prorroga
{
    // registra una sola prorroga y comprueba la disponibilidad de los equipos
    public function registrar(int $prestamoId, string $fecha, int $operadorId): void
    {
        // comprueba que la base de datos tenga la configuracion necesaria
        if (!Schema::hasColumn('prestamos', 'prorrogas') || !Schema::hasTable('configuracion')) {
            throw ValidationException::withMessages([
                'nueva_fecha_fin' => 'Falta configurar la prórroga en la base de datos.',
            ]);
        }

        DB::transaction(function () use ($prestamoId, $fecha, $operadorId) {
            // bloquea el prestamo para evitar dos prorrogas al mismo tiempo
            $prestamo = Prestamos::where('id', $prestamoId)->lockForUpdate()->firstOrFail();

            if ($prestamo->estado !== 'entregado') {
                throw ValidationException::withMessages([
                    'nueva_fecha_fin' => 'Solo se puede prorrogar un préstamo entregado.',
                ]);
            }

            if ((int) $prestamo->prorrogas !== 0) {
                throw ValidationException::withMessages([
                    'nueva_fecha_fin' => 'Este préstamo ya utilizó su prórroga.',
                ]);
            }

            // consulta los dias maximos configurados para la prorroga
            $dias = DB::table('configuracion')->where('clave', 'prorroga_max_dias')->value('valor');
            if (!is_numeric($dias) || (int) $dias < 1) {
                throw ValidationException::withMessages([
                    'nueva_fecha_fin' => 'No hay un límite de días válido para la prórroga.',
                ]);
            }

            $finActual = Carbon::parse($prestamo->fecha_fin);
            $nuevoFin = Carbon::parse($fecha);
            if ($nuevoFin->lessThanOrEqualTo($finActual)) {
                throw ValidationException::withMessages([
                    'nueva_fecha_fin' => 'La nueva fecha debe ser posterior a la fecha actual.',
                ]);
            }
            if ($nuevoFin->greaterThan($finActual->copy()->addDays((int) $dias))) {
                throw ValidationException::withMessages([
                    'nueva_fecha_fin' => 'La prórroga supera los días permitidos.',
                ]);
            }

            // obtiene los equipos pendientes de devolver
            $equipos = DB::table('prestamo_detalle')
                ->where('prestamo_id', $prestamoId)
                ->whereNull('fecha_devolucion')
                ->orderBy('equipo_id')
                ->pluck('equipo_id');

            if ($equipos->isEmpty()) {
                throw ValidationException::withMessages([
                    'nueva_fecha_fin' => 'El préstamo no tiene equipos pendientes de devolución.',
                ]);
            }

            foreach ($equipos as $equipoId) {
                // bloquea el equipo como en la creacion de prestamos
                DB::table('equipos')->where('id', $equipoId)->lockForUpdate()->first();

                // comprueba si otro prestamo ocupa el equipo durante la extension
                $traslape = DB::table('prestamos')
                    ->join('prestamo_detalle', 'prestamos.id', '=', 'prestamo_detalle.prestamo_id')
                    ->where('prestamo_detalle.equipo_id', $equipoId)
                    ->whereNull('prestamo_detalle.fecha_devolucion')
                    ->where('prestamos.id', '!=', $prestamoId)
                    ->whereIn('prestamos.estado', ['solicitado', 'aprobado', 'entregado'])
                    ->where('prestamos.fecha_inicio', '<', $nuevoFin->format('Y-m-d H:i:s'))
                    ->where('prestamos.fecha_fin', '>', $finActual->format('Y-m-d H:i:s'))
                    ->lockForUpdate()
                    ->exists();

                if ($traslape) {
                    throw ValidationException::withMessages([
                        'nueva_fecha_fin' => 'Uno de los equipos tiene otro préstamo durante la prórroga.',
                    ]);
                }
            }

            // guarda los valores anteriores y actualiza la fecha
            $antes = (object) $prestamo->getAttributes();
            $prestamo->fecha_fin = $nuevoFin->format('Y-m-d H:i:s');
            $prestamo->prorrogas = 1;
            $prestamo->save();
            $despues = (object) $prestamo->getAttributes();

            // registra la prorroga mediante el evento de auditoria
            OperacionRealizada::dispatch(
                $operadorId,
                'prorrogar',
                'prestamos',
                $prestamoId,
                $antes,
                $despues
            );
        }, 3);
    }
}
