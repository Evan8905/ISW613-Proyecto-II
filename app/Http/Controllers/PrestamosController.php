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


// permite trabajar con consultas y transacciones
use Illuminate\Support\Facades\DB;

// permite mostrar errores de validacion
use Illuminate\Validation\ValidationException;

class PrestamosController extends Controller
{

    // guarda el servicio de bitacora para utilizarlo en el controlador
    private Bitacora $bitacora;

    // recibe el servicio de bitacora cuando laravel crea el controlador
    public function __construct(Bitacora $bitacora)
    {
        // guarda el servicio recibido en la variable de la clase
        $this->bitacora = $bitacora;
    }

    // consulta los prestamos, usuarios y equipos para la vista
    public function index(Request $request)
    {

        // valida el equipo y la fecha recibidos desde el calendario
        $seleccion = $request->validate([
            'equipo_id' => 'nullable|integer|exists:equipos,id',
            'fecha' => 'nullable|date_format:Y-m-d',
        ]);

        // consulta los prestamos y los nombres del usuario y operador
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

        // consulta los profesores activos
        $profesores = User::where('estado', 1)
            ->whereIn('rol_id', function ($consulta) {
                $consulta->select('id')
                    ->from('roles')
                    ->where('nombre', 'Profesor');
            })
            ->orderBy('nombre')
            ->get();

        // consulta los operadores activos
        $operadores = User::where('estado', 1)
            ->whereIn('rol_id', function ($consulta) {
                $consulta->select('id')
                    ->from('roles')
                    ->where('nombre', 'Operador');
            })
            ->orderBy('nombre')
            ->get();

        // consulta los equipos que no estan eliminados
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


    // consulta los datos y equipos de un prestamo
    public function detalle(int $id)
    {
        // busca el prestamo y los nombres del profesor y operador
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

        // comprueba que el prestamo exista
        if (!$prestamo) {
            abort(404, 'Préstamo no encontrado.');
        }

        // consulta los equipos asociados al prestamo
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

        // envia el prestamo y sus equipos a la vista
        return view('prestamos.Prdetalle', [
            'prestamo' => $prestamo,
            'detalles' => $detalles
        ]);
    }


    // recibe la nueva fecha para prorrogar un prestamo
    public function prorrogar(Request $request, Prorroga $prorroga, int $id)
    {
        // comprueba que la persona que registra la prorroga sea operadora
        $operador = $request->user();
        $esOperador = DB::table('roles')
            ->where('id', $operador->rol_id)
            ->where('nombre', 'Operador')
            ->exists();

        if (!$esOperador) {
            return redirect()->route('dashboard')
                ->with('error', 'No tienes permiso para prorrogar préstamos.');
        }

        // valida la fecha recibida desde el formulario
        $datos = $request->validate([
            'nueva_fecha_fin' => 'required|date_format:Y-m-d\TH:i',
        ]);

        // el servicio comprueba las reglas y registra la prorroga
        $prorroga->registrar($id, $datos['nueva_fecha_fin'], $operador->id);

        return redirect()->route('prestamos.detalle', ['id' => $id])
            ->with('status', 'Prórroga registrada.');
    }

    // cambia el estado de un prestamo
    public function cambiarEstado(Request $request, int $id)
    {
        // obtiene el usuario que tiene la sesion iniciada
        $operador = $request->user();

        // comprueba que el usuario tenga el rol de operador
        $esOperador = DB::table('roles')
            ->where('id', $operador->rol_id)
            ->where('nombre', 'Operador')
            ->exists();

        // devuelve al inicio si no tiene permiso
        if (!$esOperador) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'No tienes permiso para cambiar el estado.');
        }

        // valida el estado recibido
        $datos = $request->validate([
            'estado' => 'required|in:aprobado,entregado,cancelado',
        ]);

        // actualiza el prestamo y registra el cambio juntos
        DB::transaction(function () use ($id, $datos, $operador) {

            // busca y bloquea el prestamo
            $prestamo = Prestamos::where('id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            // guarda los datos antes del cambio
            $datosAntes = (object) $prestamo->getAttributes();

            // obtiene el estado actual y el estado solicitado
            $estadoActual = $prestamo->estado;
            $estadoNuevo = $datos['estado'];

            // comprueba los cambios permitidos
            $cambioPermitido =
                ($estadoActual === 'solicitado' && in_array($estadoNuevo, ['aprobado', 'cancelado']))
                || ($estadoActual === 'aprobado' && in_array($estadoNuevo, ['entregado', 'cancelado']));

            // rechaza un cambio que no este permitido
            if (!$cambioPermitido) {
                throw ValidationException::withMessages([
                    'estado' => 'El cambio de estado no está permitido.',
                ]);
            }

            // guarda el nuevo estado
            $prestamo->estado = $estadoNuevo;
            $prestamo->save();

            // obtiene los datos despues del cambio
            $datosDespues = (object) $prestamo->getAttributes();

            // registra el cambio en la bitacora
            $this->bitacora->registrar(
                $operador->id,
                'cambiar_estado',
                'prestamos',
                $prestamo->id,
                $datosAntes,
                $datosDespues
            );
        });

        // vuelve al detalle del prestamo
        return redirect()
            ->route('prestamos.detalle', ['id' => $id])
            ->with('status', 'Estado actualizado.');
    }

    // registra la devolucion de los equipos seleccionados
    public function devolver(Request $request, int $id)
    {
        // obtiene el usuario que tiene la sesion iniciada
        $operador = $request->user();

        // comprueba que el usuario tenga el rol de operador
        $esOperador = DB::table('roles')
            ->where('id', $operador->rol_id)
            ->where('nombre', 'Operador')
            ->exists();

        // devuelve al inicio si no tiene permiso
        if (!$esOperador) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'No tienes permiso para registrar devoluciones.');
        }

        // valida los equipos seleccionados
        $datos = $request->validate([
            'equipos' => 'required|array|min:1',
            'equipos.*' => 'required|integer|distinct',
        ]);

        // guarda los cambios y la bitacora en una transaccion
        DB::transaction(function () use ($id, $datos, $operador) {

            // busca y bloquea el prestamo
            $prestamo = Prestamos::where('id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            // solo permite devoluciones de prestamos entregados
            if ($prestamo->estado !== 'entregado') {
                throw ValidationException::withMessages([
                    'equipos' => 'Solo se pueden devolver equipos de un préstamo entregado.',
                ]);
            }

            // guarda los datos anteriores del prestamo
            $datosAntes = (object) $prestamo->getAttributes();

            // guarda la fecha y hora de la devolucion
            $fechaDevolucion = now()->format('Y-m-d H:i:s');

            // recorre los equipos seleccionados
            foreach ($datos['equipos'] as $equipoId) {

                // registra la devolucion del equipo pendiente
                $actualizados = DB::table('prestamo_detalle')
                    ->where('prestamo_id', $prestamo->id)
                    ->where('equipo_id', $equipoId)
                    ->whereNull('fecha_devolucion')
                    ->update([
                        'fecha_devolucion' => $fechaDevolucion,
                    ]);

                // comprueba que el equipo pertenecia al prestamo y estaba pendiente
                if ($actualizados === 0) {
                    throw ValidationException::withMessages([
                        'equipos' => 'Uno de los equipos no pertenece al préstamo o ya fue devuelto.',
                    ]);
                }
            }

            // comprueba si quedan equipos pendientes
            $quedanPendientes = DB::table('prestamo_detalle')
                ->where('prestamo_id', $prestamo->id)
                ->whereNull('fecha_devolucion')
                ->exists();

            // cambia el estado cuando todos los equipos fueron devueltos
            if (!$quedanPendientes) {
                $prestamo->estado = 'devuelto';
                $prestamo->save();
            }

            // prepara los datos posteriores para la bitacora
            $datosDespues = (object) $prestamo->getAttributes();
            $datosDespues->equipos_devueltos = $datos['equipos'];
            $datosDespues->fecha_devolucion = $fechaDevolucion;

            // registra la devolucion
            $this->bitacora->registrar(
                $operador->id,
                'devolver',
                'prestamos',
                $prestamo->id,
                $datosAntes,
                $datosDespues
            );
        });

        // vuelve al detalle del prestamo
        return redirect()
            ->route('prestamos.detalle', ['id' => $id])
            ->with('status', 'Devolución registrada.');
    }



    // recibe y valida los datos para crear un prestamo
    // recibe y registra un prestamo con sus equipos
    public function crear(Request $request, Anticipacion $anticipacion)
    {

        // obtiene el usuario que tiene la sesion iniciada
        $operador = $request->user();

        // comprueba si el usuario de la sesion tiene el rol de operador
        $esOperador = DB::table('roles')
            ->where('id', $operador->rol_id)
            ->where('nombre', 'Operador')
            ->exists();

        // si no es operador, vuelve al inicio
        if (!$esOperador) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'No tienes permiso para crear préstamos.');
        }


        // valida los datos que llegan desde el formulario
        $datos = $request->validate([

            // comprueba que se seleccione un usuario existente
            'usuario_id' => 'required|integer|exists:usuarios,id',

            // comprueba que se seleccione al menos un equipo
            'equipos' => 'required|array|min:1',

            // comprueba que cada equipo exista y no este repetido
            'equipos.*' => 'required|integer|distinct|exists:equipos,id',

            // comprueba que la fecha de inicio sea valida
            'fecha_inicio' => 'required|date|after_or_equal:today',

            // comprueba que la fecha final sea posterior a la inicial
            'fecha_fin' => 'required|date|after:fecha_inicio',
        ]);



        // guarda los equipos seleccionados en una variable
        $equipos = $datos['equipos'];

        // ordena los identificadores de los equipos
        sort($equipos, SORT_NUMERIC);

        // inicia una transaccion para guardar todo junto
        DB::transaction(function () use ($datos, $operador, $equipos) {

            // busca el profesor seleccionado y comprueba que este activo
            $usuario = User::where('id', $datos['usuario_id'])
                ->where('estado', 1)
                ->whereIn('rol_id', function ($consulta) {
                    $consulta->select('id')
                        ->from('roles')
                        ->where('nombre', 'Profesor');
                })
                ->first();

            // comprueba si no se encontro un usuario activo
            if (!$usuario) {

                // devuelve un error al formulario
                throw ValidationException::withMessages([
                    'usuario_id' => 'El profesor seleccionado no existe o no está activo.',
                ]);
            }

            // recorre cada equipo seleccionado
            foreach ($equipos as $equipoId) {

                // busca el equipo por su identificador
                $equipo = Equipo::where('id', $equipoId)

                    // comprueba que no este eliminado
                    ->whereNull('eliminado_en')

                    // bloquea el registro durante la transaccion
                    ->lockForUpdate()

                    // obtiene el primer resultado
                    ->first();

                // comprueba si no se encontro el equipo
                if (!$equipo) {

                    // devuelve un error al formulario
                    throw ValidationException::withMessages([
                        'equipos' => 'Uno de los equipos ya no está disponible.',
                    ]);
                }

                // busca la categoria activa del equipo
                $categoria = DB::table('categorias')
                    ->where('id', $equipo->categoria_id)
                    ->whereNull('eliminado_en')
                    ->first();

                // comprueba que exista la categoria
                if (!$categoria) {
                    throw ValidationException::withMessages([
                        'equipos' => 'La categoría de uno de los equipos no está disponible.',
                    ]);
                }

                // calcula la fecha maxima permitida por la categoria
                $fechaMaxima = Carbon::parse($datos['fecha_inicio'])
                    ->addDays($categoria->dias_max_prestamo);

                // comprueba que la fecha final no supere el limite
                if (Carbon::parse($datos['fecha_fin'])->greaterThan($fechaMaxima)) {
                    throw ValidationException::withMessages([
                        'fecha_fin' => 'El préstamo supera los días permitidos para uno de los equipos.',
                    ]);
                }


                // consulta si el equipo tiene un prestamo en el mismo periodo
                $traslape = DB::table('prestamos')

                    // relaciona los prestamos con sus equipos
                    ->join(
                        'prestamo_detalle',
                        'prestamos.id',
                        '=',
                        'prestamo_detalle.prestamo_id'
                    )

                    // busca el equipo que se esta revisando
                    ->where('prestamo_detalle.equipo_id', $equipoId)

                    // solo considera los equipos que aun no se han devuelto
                    ->whereNull('prestamo_detalle.fecha_devolucion')

                    // revisa los estados que mantienen ocupado el equipo
                    ->whereIn('prestamos.estado', [
                        'solicitado',
                        'aprobado',
                        'entregado',
                    ])

                    // comprueba que el inicio existente sea anterior al nuevo fin
                    ->where('prestamos.fecha_inicio', '<', $datos['fecha_fin'])

                    // comprueba que el fin existente sea posterior al nuevo inicio
                    ->where('prestamos.fecha_fin', '>', $datos['fecha_inicio'])

                    // solicita el bloqueo de los registros encontrados
                    ->lockForUpdate()

                    // devuelve verdadero si encuentra un traslape
                    ->exists();

                // comprueba si existe un prestamo en esas fechas
                if ($traslape) {

                    // devuelve un error al formulario
                    throw ValidationException::withMessages([
                        'equipos' => 'Uno de los equipos tiene un préstamo en esas fechas.',
                    ]);
                }
            }

            // crea el registro principal del prestamo
            $prestamo = Prestamos::create([

                // guarda el usuario que recibe el prestamo
                'usuario_id' => $datos['usuario_id'],

                // guarda el operador que tiene la sesion iniciada
                'operador_id' => $operador->id,

                // asigna el estado inicial
                'estado' => 'solicitado',

                // guarda la fecha inicial
                'fecha_inicio' => $datos['fecha_inicio'],

                // guarda la fecha final
                'fecha_fin' => $datos['fecha_fin'],
            ]);

            // recorre los equipos para registrar el detalle
            foreach ($equipos as $equipoId) {

                // crea un detalle por cada equipo
                DB::table('prestamo_detalle')->insert([

                    // relaciona el detalle con el prestamo creado
                    'prestamo_id' => $prestamo->id,

                    // guarda el equipo seleccionado
                    'equipo_id' => $equipoId,
                ]);
            }


            // obtiene los datos del prestamo que se acaba de crear
            $datosDespues = (object) $prestamo->getAttributes();

            // agrega los equipos seleccionados a los datos de la bitacora
            $datosDespues->equipos = $equipos;


            // registra la creacion del prestamo en la bitacora
            $this->bitacora->registrar(
                $operador->id,
                'crear',
                'prestamos',
                $prestamo->id,
                null,
                $datosDespues
            );

            // al terminar sin errores la transaccion confirma los cambios
        });

        // vuelve al listado con un mensaje de exito
        return redirect()
            ->route('prestamos.index')
            ->with('status', 'Préstamo creado.');
    }


}
