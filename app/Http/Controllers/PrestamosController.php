<?php

namespace App\Http\Controllers;

use App\Models\Prestamos;
use App\Models\User;
use App\Models\Equipo;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Services\Bitacora;
use App\Services\Prorroga;
use App\Services\Anticipacion;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PrestamosController extends Controller
{
    // Guarda el servicio de bitácora para utilizarlo en el controlador.
    private Bitacora $bitacora;

    // Recibe el servicio de bitácora cuando Laravel crea el controlador.
    public function __construct(Bitacora $bitacora)
    {
        $this->bitacora = $bitacora;
    }

    // Consulta los préstamos, usuarios y equipos para la vista.
    public function index(Request $request)
    {
        // Valida el equipo y la fecha recibidos desde el calendario.
        $seleccion = $request->validate([
            'equipo_id' => 'nullable|integer|exists:equipos,id',
            'fecha' => 'nullable|date_format:Y-m-d',
        ]);

        // Consulta los préstamos y los nombres del usuario y operador.
        $prestamos = DB::table('prestamos')
            ->join('usuarios as usuario', 'prestamos.usuario_id', '=', 'usuario.id')
            ->join('usuarios as operador', 'prestamos.operador_id', '=', 'operador.id')
            ->select(
                'prestamos.*',
                'usuario.nombre as nombre_usuario',
                'operador.nombre as nombre_operador'
            )
            ->orderBy('prestamos.id')
            ->get();

        // Consulta los profesores activos.
        $profesores = User::where('estado', 1)
            ->whereIn('rol_id', function ($consulta) {
                $consulta->select('id')
                    ->from('roles')
                    ->where('nombre', 'Profesor');
            })
            ->orderBy('nombre')
            ->get();

        // Consulta los operadores activos.
        $operadores = User::where('estado', 1)
            ->whereIn('rol_id', function ($consulta) {
                $consulta->select('id')
                    ->from('roles')
                    ->where('nombre', 'Operador');
            })
            ->orderBy('nombre')
            ->get();

        // Consulta los equipos que no están eliminados.
        $equipos = Equipo::whereNull('eliminado_en')
            ->orderBy('nombre')
            ->get();

        return view('prestamos.Prlistado', [
            'prestamos' => $prestamos,
            'profesores' => $profesores,
            'operadores' => $operadores,
            'equipos' => $equipos,
            'equipoSeleccionado' => $seleccion['equipo_id'] ?? null,
            'fechaSeleccionada' => $seleccion['fecha'] ?? null,
        ]);
    }

    // Consulta los datos y equipos de un préstamo.
    public function detalle(int $id)
    {
        // Busca el préstamo y los nombres del profesor y operador.
        $prestamo = DB::table('prestamos')
            ->join('usuarios as usuario', 'prestamos.usuario_id', '=', 'usuario.id')
            ->join('usuarios as operador', 'prestamos.operador_id', '=', 'operador.id')
            ->select(
                'prestamos.*',
                'usuario.nombre as nombre_usuario',
                'operador.nombre as nombre_operador'
            )
            ->where('prestamos.id', $id)
            ->first();

        // Comprueba que el préstamo exista.
        if (!$prestamo) {
            abort(404, 'Préstamo no encontrado.');
        }

        // Consulta los equipos asociados al préstamo.
        $detalles = DB::table('prestamo_detalle')
            ->join('equipos', 'prestamo_detalle.equipo_id', '=', 'equipos.id')
            ->select(
                'equipos.id',
                'equipos.codigo',
                'equipos.nombre',
                'prestamo_detalle.fecha_devolucion'
            )
            ->where('prestamo_detalle.prestamo_id', $id)
            ->orderBy('equipos.nombre')
            ->get();

        // Envía el préstamo y sus equipos a la vista.
        return view('prestamos.Prdetalle', [
            'prestamo' => $prestamo,
            'detalles' => $detalles,
        ]);
    }

    // Recibe la nueva fecha para prorrogar un préstamo.
    public function prorrogar(Request $request, Prorroga $prorroga, int $id)
    {
        // Obtiene el usuario autenticado.
        $operador = $request->user();

        // Valida la fecha recibida desde el formulario.
        $datos = $request->validate([
            'nueva_fecha_fin' => 'required|date_format:Y-m-d\TH:i',
        ]);

        // El servicio comprueba las reglas y registra la prórroga.
        $prorroga->registrar(
            $id,
            $datos['nueva_fecha_fin'],
            $operador->id
        );

        return redirect()
            ->route('prestamos.detalle', ['id' => $id])
            ->with('status', 'Prórroga registrada.');
    }

    // Cambia el estado de un préstamo.
    public function cambiarEstado(Request $request, int $id)
    {
        // Obtiene el usuario autenticado.
        $operador = $request->user();

        // Valida el estado recibido.
        $datos = $request->validate([
            'estado' => 'required|in:aprobado,entregado,cancelado',
        ]);

        // Actualiza el préstamo y registra el cambio juntos.
        DB::transaction(function () use ($id, $datos, $operador) {

            // Busca y bloquea el préstamo.
            $prestamo = Prestamos::where('id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            // Guarda los datos antes del cambio.
            $datosAntes = (object) $prestamo->getAttributes();

            // Obtiene el estado actual y el estado solicitado.
            $estadoActual = $prestamo->estado;
            $estadoNuevo = $datos['estado'];

            // Comprueba los cambios permitidos.
            $cambioPermitido =
                ($estadoActual === 'solicitado' &&
                    in_array($estadoNuevo, ['aprobado', 'cancelado']))
                ||
                ($estadoActual === 'aprobado' &&
                    in_array($estadoNuevo, ['entregado', 'cancelado']));

            // Rechaza un cambio que no esté permitido.
            if (!$cambioPermitido) {
                throw ValidationException::withMessages([
                    'estado' => 'El cambio de estado no está permitido.',
                ]);
            }

            // Guarda el nuevo estado.
            $prestamo->estado = $estadoNuevo;
            $prestamo->save();

            // Obtiene los datos después del cambio.
            $datosDespues = (object) $prestamo->getAttributes();

            // Registra el cambio en la bitácora.
            $this->bitacora->registrar(
                $operador->id,
                'cambiar_estado',
                'prestamos',
                $prestamo->id,
                $datosAntes,
                $datosDespues
            );
        });

        // Vuelve al detalle del préstamo.
        return redirect()
            ->route('prestamos.detalle', ['id' => $id])
            ->with('status', 'Estado actualizado.');
    }

    // Registra la devolución de los equipos seleccionados.
    public function devolver(Request $request, int $id)
    {
        // Obtiene el usuario autenticado.
        $operador = $request->user();

        // Valida los equipos seleccionados.
        $datos = $request->validate([
            'equipos' => 'required|array|min:1',
            'equipos.*' => 'required|integer|distinct',
        ]);

        // Guarda los cambios y la bitácora en una transacción.
        DB::transaction(function () use ($id, $datos, $operador) {

            // Busca y bloquea el préstamo.
            $prestamo = Prestamos::where('id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            // Solo permite devoluciones de préstamos entregados.
            if ($prestamo->estado !== 'entregado') {
                throw ValidationException::withMessages([
                    'equipos' => 'Solo se pueden devolver equipos de un préstamo entregado.',
                ]);
            }

            // Guarda los datos anteriores del préstamo.
            $datosAntes = (object) $prestamo->getAttributes();

            // Guarda la fecha y hora de la devolución.
            $fechaDevolucion = now()->format('Y-m-d H:i:s');

            // Recorre los equipos seleccionados.
            foreach ($datos['equipos'] as $equipoId) {

                // Registra la devolución del equipo pendiente.
                $actualizados = DB::table('prestamo_detalle')
                    ->where('prestamo_id', $prestamo->id)
                    ->where('equipo_id', $equipoId)
                    ->whereNull('fecha_devolucion')
                    ->update([
                        'fecha_devolucion' => $fechaDevolucion,
                    ]);

                // Comprueba que el equipo pertenecía al préstamo
                // y estaba pendiente de devolución.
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

            // Cambia el estado cuando todos los equipos fueron devueltos.
            if (!$quedanPendientes) {
                $prestamo->estado = 'devuelto';
                $prestamo->save();
            }

            // Prepara los datos posteriores para la bitácora.
            $datosDespues = (object) $prestamo->getAttributes();

            $datosDespues->equipos_devueltos = $datos['equipos'];
            $datosDespues->fecha_devolucion = $fechaDevolucion;

            // Registra la devolución.
            $this->bitacora->registrar(
                $operador->id,
                'devolver',
                'prestamos',
                $prestamo->id,
                $datosAntes,
                $datosDespues
            );
        });

        // Vuelve al detalle del préstamo.
        return redirect()
            ->route('prestamos.detalle', ['id' => $id])
            ->with('status', 'Devolución registrada.');
    }

    // Recibe y registra un préstamo con sus equipos.
    public function crear(Request $request, Anticipacion $anticipacion)
    {
        // Obtiene el usuario autenticado.
        $operador = $request->user();

        // Valida los datos que llegan desde el formulario.
        $datos = $request->validate([

            // Comprueba que se seleccione un usuario existente.
            'usuario_id' => 'required|integer|exists:usuarios,id',

            // Comprueba que se seleccione al menos un equipo.
            'equipos' => 'required|array|min:1',

            // Comprueba que cada equipo exista y no esté repetido.
            'equipos.*' => 'required|integer|distinct|exists:equipos,id',

            // Comprueba que la fecha de inicio sea válida.
            'fecha_inicio' => 'required|date',

            // Comprueba que la fecha final sea posterior a la inicial.
            'fecha_fin' => 'required|date|after:fecha_inicio',
        ]);

        // Valida la anticipación mínima de la reserva (Regla 7).
        $anticipacion->validar($datos['fecha_inicio']);

        // Guarda los equipos seleccionados en una variable.
        $equipos = $datos['equipos'];

        // Ordena los identificadores de los equipos.
        sort($equipos, SORT_NUMERIC);

        // Inicia una transacción para guardar todo junto.
        DB::transaction(function () use ($datos, $operador, $equipos) {

            // Busca el profesor seleccionado y comprueba que esté activo.
            $usuario = User::where('id', $datos['usuario_id'])
                ->where('estado', 1)
                ->whereIn('rol_id', function ($consulta) {
                    $consulta->select('id')
                        ->from('roles')
                        ->where('nombre', 'Profesor');
                })
                ->first();

            // Comprueba si no se encontró un profesor activo.
            if (!$usuario) {
                throw ValidationException::withMessages([
                    'usuario_id' => 'El profesor seleccionado no existe o no está activo.',
                ]);
            }

            // Recorre cada equipo seleccionado.
            foreach ($equipos as $equipoId) {

                // Busca el equipo por su identificador.
                $equipo = Equipo::where('id', $equipoId)

                    // Comprueba que no esté eliminado.
                    ->whereNull('eliminado_en')

                    // Bloquea el registro durante la transacción.
                    ->lockForUpdate()

                    // Obtiene el primer resultado.
                    ->first();

                // Comprueba si no se encontró el equipo.
                if (!$equipo) {
                    throw ValidationException::withMessages([
                        'equipos' => 'Uno de los equipos ya no está disponible.',
                    ]);
                }

                // Busca la categoría activa del equipo.
                $categoria = DB::table('categorias')
                    ->where('id', $equipo->categoria_id)
                    ->whereNull('eliminado_en')
                    ->first();

                // Comprueba que exista la categoría.
                if (!$categoria) {
                    throw ValidationException::withMessages([
                        'equipos' => 'La categoría de uno de los equipos no está disponible.',
                    ]);
                }

                // Calcula la fecha máxima permitida por la categoría.
                $fechaMaxima = Carbon::parse($datos['fecha_inicio'])
                    ->addDays($categoria->dias_max_prestamo);

                // Comprueba que la fecha final no supere el límite.
                if (Carbon::parse($datos['fecha_fin'])->greaterThan($fechaMaxima)) {
                    throw ValidationException::withMessages([
                        'fecha_fin' => 'El préstamo supera los días permitidos para uno de los equipos.',
                    ]);
                }

                // Consulta si el equipo tiene un préstamo en el mismo período.
                $traslape = DB::table('prestamos')

                    // Relaciona los préstamos con sus equipos.
                    ->join(
                        'prestamo_detalle',
                        'prestamos.id',
                        '=',
                        'prestamo_detalle.prestamo_id'
                    )

                    // Busca el equipo que se está revisando.
                    ->where('prestamo_detalle.equipo_id', $equipoId)

                    // Solo considera los equipos que aún no se han devuelto.
                    ->whereNull('prestamo_detalle.fecha_devolucion')

                    // Revisa los estados que mantienen ocupado el equipo.
                    ->whereIn('prestamos.estado', [
                        'solicitado',
                        'aprobado',
                        'entregado',
                    ])

                    // Comprueba que el inicio existente sea anterior al nuevo fin.
                    ->where(
                        'prestamos.fecha_inicio',
                        '<',
                        $datos['fecha_fin']
                    )

                    // Comprueba que el fin existente sea posterior al nuevo inicio.
                    ->where(
                        'prestamos.fecha_fin',
                        '>',
                        $datos['fecha_inicio']
                    )

                    // Solicita el bloqueo de los registros encontrados.
                    ->lockForUpdate()

                    // Devuelve verdadero si encuentra un traslape.
                    ->exists();

                // Comprueba si existe un préstamo en esas fechas.
                if ($traslape) {
                    throw ValidationException::withMessages([
                        'equipos' => 'Uno de los equipos tiene un préstamo en esas fechas.',
                    ]);
                }
            }

            // Crea el registro principal del préstamo.
            $prestamo = Prestamos::create([

                // Guarda el usuario que recibe el préstamo.
                'usuario_id' => $datos['usuario_id'],

                // Guarda el operador que tiene la sesión iniciada.
                'operador_id' => $operador->id,

                // Asigna el estado inicial.
                'estado' => 'solicitado',

                // Guarda la fecha inicial.
                'fecha_inicio' => $datos['fecha_inicio'],

                // Guarda la fecha final.
                'fecha_fin' => $datos['fecha_fin'],
            ]);

            // Recorre los equipos para registrar el detalle.
            foreach ($equipos as $equipoId) {

                // Crea un detalle por cada equipo.
                DB::table('prestamo_detalle')->insert([

                    // Relaciona el detalle con el préstamo creado.
                    'prestamo_id' => $prestamo->id,

                    // Guarda el equipo seleccionado.
                    'equipo_id' => $equipoId,
                ]);
            }

            // Obtiene los datos del préstamo que se acaba de crear.
            $datosDespues = (object) $prestamo->getAttributes();

            // Agrega los equipos seleccionados a los datos de la bitácora.
            $datosDespues->equipos = $equipos;

            // Registra la creación del préstamo en la bitácora.
            $this->bitacora->registrar(
                $operador->id,
                'crear',
                'prestamos',
                $prestamo->id,
                null,
                $datosDespues
            );

            // Al terminar sin errores, la transacción confirma los cambios.
        });

        // Vuelve al listado con un mensaje de éxito.
        return redirect()
            ->route('prestamos.index')
            ->with('status', 'Préstamo creado.');
    }
}