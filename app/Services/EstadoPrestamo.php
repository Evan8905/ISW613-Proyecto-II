<?php

namespace App\Services;

use App\Models\Prestamos;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EstadoPrestamo
{
    // Define el estado inicial de los prestamos.
    public const ESTADO_INICIAL = 'solicitado';

    // Define las transiciones permitidas.
    private const TRANSICIONES = [
        'solicitado' => ['aprobado', 'cancelado'],
        'aprobado' => ['entregado', 'cancelado'],
        'entregado' => ['devuelto'],
        'devuelto' => [],
        'cancelado' => [],
    ];

    // Recibe el servicio de bitacora.
    public function __construct(private Bitacora $bitacora)
    {
    }

    // Valida si una transicion de estado esta permitida.
    private function validarTransicion(
        string $estadoActual,
        string $estadoNuevo
    ): void {

        $permitidos = self::TRANSICIONES[$estadoActual] ?? [];

        if (!in_array($estadoNuevo, $permitidos, true)) {

            throw ValidationException::withMessages([
                'estado' => 'El cambio de estado no está permitido.',
            ]);
        }
    }

    // Cambia el estado de un prestamo.
    public function cambiarEstado(
        int $id,
        string $estadoNuevo,
        int $operadorId
    ): void {

        // La devolucion debe registrarse mediante su propio metodo.
        if ($estadoNuevo === 'devuelto') {

            throw ValidationException::withMessages([
                'estado' => 'Debe registrar la devolución de los equipos.',
            ]);
        }

        DB::transaction(function () use ($id, $estadoNuevo, $operadorId) {

            // Busca y bloquea el prestamo.
            $prestamo = Prestamos::where('id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            // Guarda los datos anteriores.
            $datosAntes = (object) $prestamo->getAttributes();

            // Valida la transicion solicitada.
            $this->validarTransicion(
                $prestamo->estado,
                $estadoNuevo
            );

            // Actualiza el estado del prestamo.
            $prestamo->estado = $estadoNuevo;
            $prestamo->save();

            // Guarda los datos posteriores.
            $datosDespues = (object) $prestamo->getAttributes();

            // Registra el cambio en la bitacora.
            $this->bitacora->registrar(
                $operadorId,
                'cambiar_estado',
                'prestamos',
                $prestamo->id,
                $datosAntes,
                $datosDespues
            );
        });
    }

    // Registra la devolucion de los equipos seleccionados.
    public function devolver(
        int $id,
        array $equipos,
        int $operadorId
    ): void {

        DB::transaction(function () use ($id, $equipos, $operadorId) {

            // Busca y bloquea el prestamo.
            $prestamo = Prestamos::where('id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            // Solo permite devoluciones de prestamos entregados.
            if ($prestamo->estado !== 'entregado') {

                throw ValidationException::withMessages([
                    'equipos' => 'Solo se pueden devolver equipos de un préstamo entregado.',
                ]);
            }

            // Guarda los datos anteriores.
            $datosAntes = (object) $prestamo->getAttributes();

            // Guarda la fecha y hora de la devolucion.
            $fechaDevolucion = now()->format('Y-m-d H:i:s');

            // Recorre los equipos seleccionados.
            foreach ($equipos as $equipoId) {

                // Registra la devolucion del equipo pendiente.
                $actualizados = DB::table('prestamo_detalle')
                    ->where('prestamo_id', $prestamo->id)
                    ->where('equipo_id', $equipoId)
                    ->whereNull('fecha_devolucion')
                    ->update([
                        'fecha_devolucion' => $fechaDevolucion,
                    ]);

                // Comprueba que el equipo pertenezca al prestamo
                // y que no haya sido devuelto anteriormente.
                if ($actualizados === 0) {

                    throw ValidationException::withMessages([
                        'equipos' => 'Uno de los equipos no pertenece al préstamo o ya fue devuelto.',
                    ]);
                }
            }

            // Comprueba si quedan equipos pendientes.
            $quedanPendientes = DB::table('prestamo_detalle')
                ->where('prestamo_id', $prestamo->id)
                ->whereNull('fecha_devolucion')
                ->exists();

            // Cambia el estado cuando todos los equipos
            // fueron devueltos.
            if (!$quedanPendientes) {

                $this->validarTransicion(
                    $prestamo->estado,
                    'devuelto'
                );

                $prestamo->estado = 'devuelto';
                $prestamo->save();
            }

            // Prepara los datos posteriores.
            $datosDespues = (object) $prestamo->getAttributes();

            $datosDespues->equipos_devueltos = $equipos;
            $datosDespues->fecha_devolucion = $fechaDevolucion;

            // Registra la devolucion en la bitacora.
            $this->bitacora->registrar(
                $operadorId,
                'devolver',
                'prestamos',
                $prestamo->id,
                $datosAntes,
                $datosDespues
            );
        });
    }
}