<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RevisarPrestamosVencidos implements ShouldQueue
{
    use Queueable;

    // consulta los prestamos vencidos pendientes de devolucion
    public function handle(): void
    {
        $cantidad = DB::table('prestamos')
            ->where('estado', 'entregado')
            ->where('fecha_fin', '<', now())
            ->whereExists(function ($consulta) {
                $consulta->selectRaw('1')
                    ->from('prestamo_detalle')
                    ->whereColumn(
                        'prestamo_detalle.prestamo_id',
                        'prestamos.id'
                    )
                    ->whereNull('fecha_devolucion');
            })
            ->count();

        // registra el resultado de la revision
        Log::info('Revision de prestamos vencidos', [
            'cantidad' => $cantidad,
        ]);
    }
}