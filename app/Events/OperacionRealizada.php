<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;

class OperacionRealizada
{
    use Dispatchable;

    public function __construct(
        public int $usuarioId,
        public string $accion,
        public string $entidad,
        public int $id,
        public ?object $antes,
        public object $despues
    ) {
    }
}