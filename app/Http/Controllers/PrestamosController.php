<?php

namespace App\Http\Controllers;

use App\Models\Prestamos;
use App\Models\User;
use App\Models\Equipo;
use Illuminate\Http\Request;

// permite trabajar con consultas y transacciones
use Illuminate\Support\Facades\DB;

// permite mostrar errores de validacion
use Illuminate\Validation\ValidationException;

class PrestamosController extends Controller
{
    // consulta los prestamos, usuarios y equipos para la vista
    public function index()
    {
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
            'equipos' => $equipos
        ]);
    }

    // recibe y valida los datos para crear un prestamo
    // recibe y registra un prestamo con sus equipos
    public function crear(Request $request)
    {
        // valida los datos que llegan desde el formulario
        $datos = $request->validate([

            // comprueba que se seleccione un usuario existente
            'usuario_id' => 'required|integer|exists:usuarios,id',

            // comprueba que se seleccione al menos un equipo
            'equipos' => 'required|array|min:1',

            // comprueba que cada equipo exista y no este repetido
            'equipos.*' => 'required|integer|distinct|exists:equipos,id',

            // comprueba que la fecha de inicio sea valida
            'fecha_inicio' => 'required|date',

            // comprueba que la fecha final sea posterior a la inicial
            'fecha_fin' => 'required|date|after:fecha_inicio',
        ]);

        // obtiene el usuario que tiene la sesion iniciada
        $operador = $request->user();

        // guarda los equipos seleccionados en una variable
        $equipos = $datos['equipos'];

        // ordena los identificadores de los equipos
        sort($equipos, SORT_NUMERIC);

        // inicia una transaccion para guardar todo junto
        DB::transaction(function () use ($datos, $operador, $equipos) {

            // busca el usuario seleccionado
            $usuario = User::where('id', $datos['usuario_id'])

                // comprueba que la cuenta este activa
                ->where('estado', 1)

                // obtiene el primer resultado
                ->first();

            // comprueba si no se encontro un usuario activo
            if (!$usuario) {

                // devuelve un error al formulario
                throw ValidationException::withMessages([
                    'usuario_id' => 'El usuario seleccionado no está activo.',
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

            // al terminar sin errores la transaccion confirma los cambios
        });

        // vuelve al listado con un mensaje de exito
        return redirect()
            ->route('prestamos.index')
            ->with('status', 'Préstamo creado.');
    }


}