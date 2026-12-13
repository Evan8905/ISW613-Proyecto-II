@extends('layouts.app')

@section('title', 'Gestión de proveedores')

@section('content')

    {{-- encabezado del modulo --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="mb-0">Gestión de proveedores</h2>

        <button type="button"
                class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#modalCrearProveedor">
            Nuevo proveedor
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

            <form id="formBuscarProveedores"
                  action="{{ route('proveedores.index') }}"
                  method="get">

                <div class="input-group">

                    <span class="input-group-text bg-white">
                        <i class="bi bi-search"></i>
                    </span>

                    <input type="search"
                           class="form-control"
                           id="filtro"
                           name="filtro"
                           value="{{ $filtro }}"
                           maxlength="150"
                           aria-label="Buscar proveedor"
                           placeholder="Buscar por nombre...">

                </div>

            </form>

        </div>

        {{-- cantidad de proveedores por pagina --}}
        <div class="col-12 col-md-3">

            <form action="{{ route('proveedores.index') }}" method="get">

                <input type="hidden" name="filtro" value="{{ $filtro }}">

                <select id="cantidad_proveedores"
                        name="cantidad_proveedores"
                        class="form-select"
                        aria-label="Proveedores por página"
                        onchange="this.form.submit()">

                    @foreach ($cantidadesPermitidas as $opcion)
                        <option value="{{ $opcion }}"
                                @selected($limite === $opcion)>
                            {{ $opcion }} por página
                        </option>
                    @endforeach

                </select>

            </form>

        </div>

        {{-- boton buscar --}}
        <div class="col-12 col-md-2">

            <button type="submit"
                    form="formBuscarProveedores"
                    class="btn btn-primary w-100">
                Buscar
            </button>

        </div>

    </div>

    {{-- tabla de proveedores --}}
    <div class="card shadow-sm mb-4">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">

                    <tr>
                        <th scope="col">Nombre</th>
                        <th scope="col">Contacto</th>
                        <th scope="col">Información general</th>
                        <th scope="col" class="text-center">Acciones</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($Proveedores as $proveedor)

                        <tr>

                            <td>{{ $proveedor->nombre }}</td>

                            <td>{{ $proveedor->contacto }}</td>

                            <td>{{ $proveedor->informacion_general }}</td>

                            <td>

                                <div class="d-flex justify-content-center gap-2">

                                    {{-- carga los datos para editar --}}
                                    <a href="{{ route('proveedores.index', ['editar' => $proveedor->id]) }}"
                                       class="btn btn-sm text-warning-emphasis"
                                       title="Editar proveedor"
                                       aria-label="Editar proveedor">

                                        <i class="bi bi-pencil-square fs-5"></i>

                                    </a>

                                    {{-- abre la confirmacion de desactivacion --}}
                                    <button type="button"
                                            class="btn btn-sm text-danger"
                                            title="Desactivar proveedor"
                                            aria-label="Desactivar proveedor"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEliminarProveedor"
                                            data-id="{{ $proveedor->id }}">

                                        <i class="bi bi-trash fs-5"></i>

                                    </button>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                No se encontraron proveedores registrados.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    {{-- paginacion de proveedores --}}
    @if ($Proveedores->hasPages())

        <nav class="d-flex justify-content-end mb-4"
             aria-label="Paginación de proveedores">

            <ul class="pagination mb-0 gap-1">

                {{-- pagina anterior --}}
                <li class="page-item {{ $Proveedores->onFirstPage() ? 'disabled' : '' }}">

                    <a class="page-link rounded"
                       href="{{ $Proveedores->previousPageUrl() ?? '#' }}"
                       aria-label="Página anterior">

                        <i class="bi bi-chevron-left"></i>

                    </a>

                </li>

                {{-- numeros de pagina --}}
                @for ($numero = 1; $numero <= $Proveedores->lastPage(); $numero++)

                    <li class="page-item {{ $numero === $Proveedores->currentPage() ? 'active' : '' }}">

                        <a class="page-link rounded"
                           href="{{ $Proveedores->url($numero) }}">
                            {{ $numero }}
                        </a>

                    </li>

                @endfor

                {{-- pagina siguiente --}}
                <li class="page-item {{ $Proveedores->hasMorePages() ? '' : 'disabled' }}">

                    <a class="page-link rounded"
                       href="{{ $Proveedores->nextPageUrl() ?? '#' }}"
                       aria-label="Página siguiente">

                        <i class="bi bi-chevron-right"></i>

                    </a>

                </li>

            </ul>

        </nav>

    @endif

    {{-- modales de proveedores --}}
    @include('proveedores.Pcrear')
    @include('proveedores.Peditar')
    @include('proveedores.Peliminar')

@endsection

@section('scripts')

    <script>

        // envia el id seleccionado al modal de desactivacion
        const modalEliminar = document.getElementById('modalEliminarProveedor');

        modalEliminar.addEventListener('show.bs.modal', function (event) {

            const boton = event.relatedTarget;

            document.getElementById('eliminar_proveedor_id').value =
                boton.dataset.id;

        });

        @if ($proveedorEditar)

            // abre el modal cuando el controlador carga un proveedor
            const modalEditar = new bootstrap.Modal(
                document.getElementById('modalEditarProveedor')
            );

            modalEditar.show();

        @endif

    </script>

@endsection