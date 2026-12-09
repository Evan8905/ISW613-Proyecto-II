<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class Bitacora
{
    // esto es nuevo, reutiliza el registro de usuarios para otros modulos
    public function registrar(
        int $usuarioId,
        string $accion,
        string $entidad,
        int $id,
        ?object $antes,
        object $despues
    ): void {
        DB::table('bitacora')->insert([
            'usuario_id' => $usuarioId,
            'accion' => $accion,
            'entidad' => $entidad,
            'entidad_id' => $id,
            'valores_antes' => $antes === null ? null : json_encode($antes, JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR),
            'valores_despues' => json_encode($despues, JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR),
            'creado_en' => now(),
        ]);
    }
}
