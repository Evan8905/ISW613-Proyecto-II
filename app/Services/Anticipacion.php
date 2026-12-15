<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class Anticipacion
{
    // valida la anticipacion minima de una reserva
    public function validar(string $fechaInicio): void
    {
        // consulta las horas minimas configuradas
        $horas = DB::table('configuracion')
            ->where('clave', 'anticipacion_min_horas')
            ->value('valor');

        // comprueba que exista una configuracion valida
        if (!is_numeric($horas) || (int) $horas < 0) {
            throw ValidationException::withMessages([
                'fecha_inicio' => 'No hay una configuración válida de anticipación mínima.',
            ]);
        }

        $ahora = Carbon::now();
        $inicio = Carbon::parse($fechaInicio);

        // rechaza fechas de inicio en el pasado
        if ($inicio->lessThan($ahora)) {
            throw ValidationException::withMessages([
                'fecha_inicio' => 'La fecha de inicio no puede estar en el pasado.',
            ]);
        }

        // calcula la fecha minima permitida
        $inicioMinimo = $ahora->copy()->addHours((int) $horas);

        // valida las horas de anticipacion
        if ($inicio->lessThan($inicioMinimo)) {
            throw ValidationException::withMessages([
                'fecha_inicio' => "La reserva debe solicitarse con al menos {$horas} horas de anticipación.",
            ]);
        }
    }
}