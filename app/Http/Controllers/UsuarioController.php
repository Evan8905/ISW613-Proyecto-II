<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

// gestiona las cuentas del esquema existente, las rutas verifican el permiso de administrador
class UsuarioController extends Controller
{
    // opciones de paginacion que tambien acepta el formulario
    private const CANTIDADES = [5, 10, 20];

    // campos visibles y auditables, excluye el hash de contraseña
    private const CAMPOS = ['id', 'nombre', 'correo', 'rol_id', 'estado'];
    /** prepara el listado de activos y, opcionalmente, carga una cuenta para editar */
    public function index(Request $request)
    {
        // valida los parametros de la url antes de consultar la base de datos
        $datos = $request->validate([
            'buscar' => 'nullable|string|max:100',
            'editar' => 'nullable|integer|min:1',
            'buscar_correo' => 'nullable|email|max:150',
            'cantidad_usuarios' => 'nullable|integer|in:5,10,20',
            'pagina' => 'nullable|integer|min:1',
        ]);

        // el enlace editar selecciona por id, el formulario de busqueda selecciona por correo exacto
        $busqueda = $datos['buscar'] ?? '';
        $usuarioEditar = null;

        if (isset($datos['editar'])) {
            $usuarioEditar = User::findOrFail($datos['editar']);
        }

        if (isset($datos['buscar_correo'])) {
            $usuarioEditar = User::where('correo', $datos['buscar_correo'])->first();
        }

        // recupera la preferencia guardada, usa diez filas si falta o es invalida
        $cantidad = (int) $request->cookie('cantidad_usuarios', 10);
        if (! in_array($cantidad, self::CANTIDADES, true)) {
            $cantidad = 10;
        }

        // cambiar la cantidad vuelve a la primera pagina y guarda la preferencia por 30 dias
        $pagina = (int) ($datos['pagina'] ?? 1);
        if (isset($datos['cantidad_usuarios'])) {
            $cantidad = (int) $datos['cantidad_usuarios'];
            Cookie::queue('cantidad_usuarios', (string) $cantidad, 60 * 24 * 30);
            $pagina = 1;
        }

        // cuenta los usuarios activos que coinciden con el nombre
        $filtro = '%'.$busqueda.'%';
        $total = (int) DB::scalar(
            'SELECT COUNT(*) FROM usuarios WHERE estado = 1 AND nombre LIKE ?',
            [$filtro]
        );

        // calcula cuantos registros se saltan para llegar a la pagina
        $ultimaPagina = max(1, (int) ceil($total / $cantidad));
        $pagina = min($pagina, $ultimaPagina);
        $offset = ($pagina - 1) * $cantidad;

        // los valores del arreglo corresponden a los signos de pregunta del sql
        $filas = DB::select(
            'SELECT id, nombre, correo, rol_id, estado
             FROM usuarios
             WHERE estado = 1 AND nombre LIKE ?
             ORDER BY id LIMIT ? OFFSET ?',
            [$filtro, $cantidad, $offset]
        );

        $usuarios = new LengthAwarePaginator($filas, $total, $cantidad, $pagina, [
            'path' => $request->url(),
            'pageName' => 'pagina',
        ]);
        $usuarios->appends(['buscar' => $busqueda]);
        $roles = DB::table('roles')->orderBy('nombre')->pluck('nombre', 'id');

        // blade recibe las filas, la cuenta seleccionada, los roles y el estado de la busqueda
        return view('usuarios', [
            'users' => $usuarios,
            'editing' => $usuarioEditar,
            'search' => $busqueda,
            'roles' => $roles,
            'cantidad' => $cantidad,
            'cantidades' => self::CANTIDADES,
            'correoNoEncontrado' => isset($datos['buscar_correo']) && $usuarioEditar === null,
        ]);
    }

    /** recibe la accion del formulario y decide que operacion ejecutar */
    public function procesar(Request $request)
    {
        $datos = $request->validate([
            'accion' => 'required|in:crear,actualizar,eliminar',
        ]);

        if ($datos['accion'] === 'crear') {
            return $this->crear($request);
        }

        $datos = $request->validate(['id' => 'required|integer|min:1']);
        $usuario = User::findOrFail($datos['id']);

        if ($request->input('accion') === 'actualizar') {
            return $this->actualizar($request, $usuario);
        }

        return $this->eliminar($request, $usuario);
    }

    /** crea un usuario, genera el hash de la contraseña y registra la creacion */
    private function crear(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:100',
            'correo' => 'required|email|max:150|unique:usuarios,correo',
            'rol_id' => 'required|integer|exists:roles,id',
            'password' => ['required', 'string', 'min:8', 'regex:/\A.{1,72}\z/s', 'confirmed'],
        ]);

        // el alta y la bitacora se guardan juntas, la transaccion revierte el alta si falla el registro
        try {
            DB::transaction(function () use ($request, $datos) {
                // guarda el hash y obtiene el id generado para leer los valores definitivos de la fila
                DB::insert(
                    'INSERT INTO usuarios (nombre, correo, rol_id, password_hash)
                     VALUES (:nombre, :correo, :rol_id, :password_hash)',
                    [
                        'nombre' => $datos['nombre'],
                        'correo' => $datos['correo'],
                        'rol_id' => $datos['rol_id'],
                        'password_hash' => Hash::make($datos['password']),
                    ]
                );
                $id = (int) DB::connection()->getPdo()->lastInsertId();

                $despues = DB::table('usuarios')->where('id', $id)->first(self::CAMPOS);
                $this->registrarBitacora($request, 'crear', $id, null, $despues);
            });
        } catch (UniqueConstraintViolationException) {
            // el indice unico tambien protege cuando dos solicitudes intentan guardar el mismo correo
            throw ValidationException::withMessages(['correo' => 'El correo ya está registrado.']);
        }

        return to_route('usuarios.index')->with('status', 'Usuario creado.');
    }

    /** actualiza nombre, correo, rol y estado de la cuenta identificada en el formulario */
    private function actualizar(Request $request, User $usuario)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:100',
            // la cuenta puede conservar su correo, la unicidad se comprueba contra las demas filas
            'correo' => ['required', 'email', 'max:150', Rule::unique('usuarios', 'correo')->ignore($usuario)],
            'rol_id' => 'required|integer|exists:roles,id',
            'estado' => 'required|boolean',
        ]);

        try {
            DB::transaction(function () use ($request, $usuario, $datos) {
                // bloquea la fila hasta terminar la transaccion para auditar un estado anterior consistente
                $antes = DB::table('usuarios')->where('id', $usuario->id)->lockForUpdate()->first(self::CAMPOS);
                abort_if($antes === null, 404);

                // solo se escriben los campos validados, el hash queda fuera de la actualizacion
                DB::update(
                    'UPDATE usuarios SET nombre = :nombre, correo = :correo,
                     rol_id = :rol_id, estado = :estado WHERE id = :id',
                    $datos + ['id' => $usuario->id]
                );
                $despues = DB::table('usuarios')->where('id', $usuario->id)->first(self::CAMPOS);
                $this->registrarBitacora($request, 'actualizar', $usuario->id, $antes, $despues);
            });
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['correo' => 'El correo ya está registrado.']);
        }

        return to_route('usuarios.index')->with('status', 'Usuario actualizado.');
    }

    /** desactiva una cuenta al cambiar su estado y conserva la fila en la tabla */
    private function eliminar(Request $request, User $usuario)
    {
        // la accion eliminar impide que el administrador desactive su propia cuenta
        if ($request->user()->is($usuario)) {
            return back()->withErrors(['estado' => 'No puedes desactivar tu propia cuenta.']);
        }
        // solo se desactiva una cuenta activa, el bloqueo evita auditar dos veces la misma baja concurrente
        DB::transaction(function () use ($request, $usuario) {
            $antes = DB::table('usuarios')->where('id', $usuario->id)
                ->where('estado', true)->lockForUpdate()->first(self::CAMPOS);

            if ($antes === null) {
                throw ValidationException::withMessages(['estado' => 'El usuario ya no está activo.']);
            }

            DB::update('UPDATE usuarios SET estado = 0 WHERE id = :id', ['id' => $usuario->id]);
            $despues = clone $antes;
            $despues->estado = 0;
            $this->registrarBitacora($request, 'eliminar', $usuario->id, $antes, $despues);
        });

        return to_route('usuarios.index')->with('status', 'Usuario desactivado.');
    }

    /** guarda el autor y las versiones anterior y posterior, el esquema remoto carece de columna ip */
    private function registrarBitacora(Request $request, string $accion, int $id, ?object $antes, object $despues): void
    {
        // los estados recibidos contienen solo campos, una creacion no tiene estado anterior
        DB::table('bitacora')->insert([
            'usuario_id' => $request->user()->id,
            'accion' => $accion,
            'entidad' => 'usuarios',
            'entidad_id' => $id,
            'valores_antes' => $antes === null ? null : json_encode($antes, JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR),
            'valores_despues' => json_encode($despues, JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR),
            'creado_en' => now(),
        ]);
    }
}
