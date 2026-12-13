@extends('layouts.app')

@section('title', 'Gestión de usuarios')

@section('content')

    {{-- encabezado del modulo --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="mb-0">Gestión de usuarios</h2>

        <button type="button"
                class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#modalCrearUsuario">
            Nuevo usuario
        </button>

    </div>

    {{-- mensaje de la ultima operacion --}}
    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif

    {{-- errores de validacion --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- filtros de busqueda --}}
    <div class="row g-2 mb-4">

        {{-- busqueda por nombre --}}
        <div class="col-12 col-md-7">

            <form id="formBuscarUsuarios"
                  action="{{ route('usuarios.index') }}"
                  method="get">

                <div class="input-group">

                    <span class="input-group-text bg-white">
                        <i class="bi bi-search"></i>
                    </span>

                    <input type="search"
                           class="form-control"
                           id="buscar"
                           name="buscar"
                           value="{{ $search }}"
                           maxlength="100"
                           aria-label="Buscar usuario"
                           placeholder="Buscar por nombre...">

                </div>

            </form>

        </div>

        {{-- cantidad de usuarios por pagina --}}
        <div class="col-12 col-md-3">

            <form action="{{ route('usuarios.index') }}" method="get">

                <input type="hidden" name="buscar" value="{{ $search }}">

                <select id="cantidad_usuarios"
                        name="cantidad_usuarios"
                        class="form-select"
                        aria-label="Usuarios por página"
                        onchange="this.form.submit()">

                    @foreach ($cantidades as $opcion)
                        <option value="{{ $opcion }}"
                                @selected($cantidad === $opcion)>
                            {{ $opcion }} por página
                        </option>
                    @endforeach

                </select>

            </form>

        </div>

        {{-- boton buscar --}}
        <div class="col-12 col-md-2">

            <button type="submit"
                    form="formBuscarUsuarios"
                    class="btn btn-primary w-100">
                Buscar
            </button>

        </div>

    </div>

    {{-- tabla de usuarios --}}
    <div class="card shadow-sm mb-4">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">

                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Correo</th>
                        <th scope="col">Rol</th>
                        <th scope="col">Estado</th>
                        <th scope="col" class="text-center">Acciones</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($users as $user)

                        <tr>

                            <td>{{ $user->id }}</td>

                            <td>{{ $user->nombre }}</td>

                            <td>{{ $user->correo }}</td>

                            <td>{{ $roles[$user->rol_id] ?? $user->rol_id }}</td>

                            <td>
                                {{ $user->estado ? 'Activo' : 'Inactivo' }}
                            </td>

                            <td>

                                <div class="d-flex justify-content-center gap-2">

                                    {{-- carga los datos para editar --}}
                                    <a href="{{ route('usuarios.index', ['editar' => $user->id]) }}"
                                       class="btn btn-sm text-warning-emphasis"
                                       title="Editar usuario"
                                       aria-label="Editar usuario">

                                        <i class="bi bi-pencil-square fs-5"></i>

                                    </a>

                                    {{-- abre la confirmacion de desactivacion --}}
                                    @if ($user->estado && (int) auth()->id() !== (int) $user->id)

                                        <button type="button"
                                                class="btn btn-sm text-danger"
                                                title="Desactivar usuario"
                                                aria-label="Desactivar usuario"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEliminarUsuario"
                                                data-id="{{ $user->id }}">

                                            <i class="bi bi-trash fs-5"></i>

                                        </button>

                                    @endif

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                No se encontraron usuarios registrados.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    {{-- paginacion de usuarios --}}
    @if ($users->hasPages())

        <nav class="d-flex justify-content-end mb-4"
             aria-label="Paginación de usuarios">

            <ul class="pagination mb-0 gap-1">

                {{-- pagina anterior --}}
                <li class="page-item {{ $users->onFirstPage() ? 'disabled' : '' }}">

                    <a class="page-link rounded"
                       href="{{ $users->previousPageUrl() ?? '#' }}"
                       aria-label="Página anterior">

                        <i class="bi bi-chevron-left"></i>

                    </a>

                </li>

                {{-- numeros de pagina --}}
                @for ($numero = 1; $numero <= $users->lastPage(); $numero++)

                    <li class="page-item {{ $numero === $users->currentPage() ? 'active' : '' }}">

                        <a class="page-link rounded"
                           href="{{ $users->url($numero) }}">
                            {{ $numero }}
                        </a>

                    </li>

                @endfor

                {{-- pagina siguiente --}}
                <li class="page-item {{ $users->hasMorePages() ? '' : 'disabled' }}">

                    <a class="page-link rounded"
                       href="{{ $users->nextPageUrl() ?? '#' }}"
                       aria-label="Página siguiente">

                        <i class="bi bi-chevron-right"></i>

                    </a>

                </li>

            </ul>

        </nav>

    @endif

    {{-- buscar una cuenta por correo --}}
    <form action="{{ route('usuarios.index') }}"
          method="get"
          class="mb-4">

        <label for="buscar_correo" class="form-label">
            Buscar usuario para editar por correo
        </label>

        <div class="input-group">

            <input type="email"
                   id="buscar_correo"
                   name="buscar_correo"
                   class="form-control"
                   maxlength="150"
                   required>

            <button type="submit" class="btn btn-outline-primary">
                Buscar por correo
            </button>

        </div>

        @if ($correoNoEncontrado)
            <p class="mt-2">No se encontró un usuario con ese correo.</p>
        @endif

    </form>

    {{-- modales de usuarios --}}
    @include('usuarios.Ucrear')
    @include('usuarios.Ueditar')
    @include('usuarios.Ueliminar')

@endsection

@section('scripts')

    <script>

        // envia el id seleccionado al modal de desactivacion
        const modalEliminar = document.getElementById('modalEliminarUsuario');

        modalEliminar.addEventListener('show.bs.modal', function (event) {

            const boton = event.relatedTarget;

            document.getElementById('eliminar_usuario_id').value =
                boton.dataset.id;

        });

        @if ($editing)

            // abre el modal cuando el controlador carga un usuario
            const modalEditar = new bootstrap.Modal(
                document.getElementById('modalEditarUsuario')
            );

            modalEditar.show();

        @endif

    </script>

@endsection