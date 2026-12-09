{{-- reutiliza el html base y bootstrap del layout compartido --}}
@extends('layouts.app')

@section('title', 'Gestión de usuarios')

@section('content')
    <h1 class="h3 mb-4">Gestión de usuarios</h1>

    {{-- muestra el aviso de exito de la ultima accion despues de la redireccion --}}
    @if (session('status'))
        <p class="alert alert-success" role="status">{{ session('status') }}</p>
    @endif

    {{-- laravel devuelve aqui los errores de validacion de los formularios --}}
    @if ($errors->any())
        <ul class="alert alert-danger list-unstyled" role="alert">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    {{-- la consulta get filtra por nombre el listado de cuentas activas --}}
    <form action="{{ route('usuarios.index') }}" method="get" class="mb-4">
        <label for="buscar" class="form-label">Filtrar usuarios activos por nombre</label>
        <div class="input-group">
            <input id="buscar" name="buscar" class="form-control" value="{{ $search }}" maxlength="100">
            <button class="btn btn-outline-primary">Buscar</button>
        </div>
    </form>

    {{-- cambia el tamaño de pagina y conserva el filtro con un campo oculto --}}
    <form action="{{ route('usuarios.index') }}" method="get" class="mb-4">
        <input type="hidden" name="buscar" value="{{ $search }}">
        <label for="cantidad_usuarios" class="form-label">Usuarios por página</label>
        <div class="input-group">
            <select id="cantidad_usuarios" name="cantidad_usuarios" class="form-select">
                @foreach ($cantidades as $opcion)
                    <option value="{{ $opcion }}" @selected($cantidad === $opcion)>{{ $opcion }}</option>
                @endforeach
            </select>
            <button class="btn btn-outline-primary">Aplicar</button>
        </div>
    </form>

    {{-- muestra la pagina actual de usuarios, los enlaces seleccionan una cuenta por id --}}
    <div class="table-responsive bg-white border rounded shadow-sm mb-3">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Nombre</th>
                    <th scope="col">Correo</th>
                    <th scope="col">Rol</th>
                    <th scope="col">Estado</th>
                    <th scope="col">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->nombre }}</td>
                        <td>{{ $user->correo }}</td>
                        <td>{{ $roles[$user->rol_id] ?? $user->rol_id }}</td>
                        <td>{{ $user->estado ? 'Activo' : 'Inactivo' }}</td>
                        <td>
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('usuarios.index', ['editar' => $user->id, 'buscar' => $search, 'pagina' => $users->currentPage()]) }}#formulario">Editar</a>
                            @if ($user->estado && (int) auth()->id() !== (int) $user->id)
                                <a class="btn btn-sm btn-outline-danger" href="{{ route('usuarios.index', ['editar' => $user->id]) }}#desactivar">Desactivar</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">No se encontraron usuarios.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- los enlaces del paginador conservan el filtro de nombre --}}
    @if ($users->hasPages())
        <nav class="d-flex gap-3 mb-4" aria-label="Páginas de usuarios">
            @if ($users->previousPageUrl())
                <a href="{{ $users->previousPageUrl() }}">Anterior</a>
            @endif
            <span>Página {{ $users->currentPage() }} de {{ $users->lastPage() }}</span>
            @if ($users->nextPageUrl())
                <a href="{{ $users->nextPageUrl() }}">Siguiente</a>
            @endif
        </nav>
    @endif

    {{-- busca un correo exacto para cargar el formulario, incluso si la cuenta esta inactiva --}}
    <form action="{{ route('usuarios.index') }}#formulario" method="get" class="mb-4">
        <label for="buscar_correo" class="form-label">Buscar usuario para editar por correo</label>
        <div class="input-group">
            <input id="buscar_correo" name="buscar_correo" type="email" class="form-control" maxlength="150" required>
            <button class="btn btn-outline-primary">Buscar por correo</button>
        </div>
        @if ($correoNoEncontrado)
            <p class="mt-2" role="status">No se encontró un usuario con ese correo.</p>
        @endif
    </form>

    {{-- en modo edicion se precargan los datos, old() recupera los valores enviados si falla la validacion --}}
    <section id="formulario" class="bg-white border rounded shadow-sm p-4 mb-4">
        <h2 class="h5 mb-3">{{ $editing ? 'Editar usuario' : 'Crear usuario' }}</h2>
        <form method="post" action="{{ route('usuarios.procesar') }}">
            {{-- csrf protege el envio y accion indica que operacion ejecutar --}}
            @csrf
            <input type="hidden" name="accion" value="{{ $editing ? 'actualizar' : 'crear' }}">
            @if ($editing)
                <input type="hidden" name="id" value="{{ $editing->id }}">
            @endif

            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre</label>
                <input id="nombre" name="nombre" class="form-control" value="{{ old('nombre', $editing?->nombre) }}" maxlength="100" required>
            </div>
            <div class="mb-3">
                <label for="correo" class="form-label">Correo</label>
                <input id="correo" name="correo" type="email" class="form-control" value="{{ old('correo', $editing?->correo) }}" maxlength="150" required>
            </div>
            <div class="mb-3">
                <label for="rol_id" class="form-label">Rol</label>
                <select id="rol_id" name="rol_id" class="form-select" required>
                    <option value="">Selecciona un rol</option>
                    @foreach ($roles as $code => $label)
                        <option value="{{ $code }}" @selected((string) old('rol_id', $editing?->rol_id ?? '') === (string) $code)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            {{-- la edicion permite cambiar el estado, el alta pide contraseña y confirmacion --}}
            @if ($editing)
                <div class="mb-3">
                    <label for="estado" class="form-label">Estado</label>
                    <select id="estado" name="estado" class="form-select">
                        <option value="1" @selected((bool) old('estado', $editing->estado))>Activo</option>
                        <option value="0" @selected(! (bool) old('estado', $editing->estado))>Inactivo</option>
                    </select>
                </div>
            @else
                <div class="mb-3">
                    <label for="password" class="form-label">Contraseña</label>
                    <input id="password" name="password" type="password" class="form-control" minlength="8" maxlength="72" autocomplete="new-password" required>
                </div>
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Confirmar contraseña</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" autocomplete="new-password" required>
                </div>
            @endif

            <button class="btn btn-primary">{{ $editing ? 'Guardar cambios' : 'Crear usuario' }}</button>
            @if ($editing)
                <a class="btn btn-link" href="{{ route('usuarios.index') }}">Cancelar</a>
            @endif
        </form>
    </section>

    {{-- la confirmacion aparece para una cuenta activa distinta de la cuenta de la sesion --}}
    @if ($editing?->estado && ! auth()->user()->is($editing))
        <section id="desactivar" class="bg-white border rounded shadow-sm p-4 mb-4">
            <h2 class="h5 mb-3">Desactivar usuario</h2>
            <p>¿Quieres desactivar a {{ $editing->nombre }} ({{ $editing->correo }})?</p>
            <form method="post" action="{{ route('usuarios.procesar') }}">
                @csrf
                {{-- eliminar envia el id de la cuenta que se quiere desactivar --}}
                <input type="hidden" name="accion" value="eliminar">
                <input type="hidden" name="id" value="{{ $editing->id }}">
                <button class="btn btn-danger">Confirmar desactivación</button>
            </form>
        </section>
    @endif
    
@endsection
