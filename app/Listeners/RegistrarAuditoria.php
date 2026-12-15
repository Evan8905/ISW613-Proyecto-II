<?php

namespace App\Listeners;

use App\Events\OperacionRealizada;
use App\Services\Bitacora;

class RegistrarAuditoria
{
    public function __construct(
        private Bitacora $bitacora
    ) {
    }

    // registra la operacion recibida mediante el evento
    public function handle(OperacionRealizada $evento): void
    {
        $this->bitacora->registrar(
            $evento->usuarioId,
            $evento->accion,
            $evento->entidad,
            $evento->id,
            $evento->antes,
            $evento->despues
        );
    }
}