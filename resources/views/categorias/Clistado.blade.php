@extends('layouts.app')

@section('title', 'Gestión de categorías')

@section('content')

    {{-- encabezado del modulo --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="mb-0">Gestión de categorías</h2>

        <button type="button"
                class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#modalCrearCategoria">
            Nueva categoría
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

            <form id="formBuscarCategorias"
                  action="{{ route('categorias.index') }}"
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
                           maxlength="100"
                           aria-label="Buscar categoría"
                           placeholder="Buscar por nombre...">

                </div>

            </form>

        </div>

        {{-- cantidad de categorias por pagina --}}
        <div class="col-12 col-md-3">

            <form action="{{ route('categorias.index') }}" method="get">

                <input type="hidden" name="filtro" value="{{ $filtro }}">

                <select id="cantidad_categorias"
                        name="cantidad_categorias"
                        class="form-select"
                        aria-label="Categorías por página"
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
                    form="formBuscarCategorias"
                    class="btn btn-primary w-100">
                Buscar
            </button>

        </div>

    </div>

    {{-- tabla de categorias --}}
    <div class="card shadow-sm mb-4">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">

                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Días máximos de préstamo</th>
                        <th scope="col">Estado</th>
                        <th scope="col" class="text-center">Acciones</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($Categorias as $categoria)

                        <tr>

                            <td>{{ $categoria->id }}</td>

                            <td>{{ $categoria->nombre }}</td>

                            <td>{{ $categoria->dias_max_prestamo }}</td>

                            <td>
                                {{ $categoria->eliminado_en === null ? 'Activo' : 'Inactivo' }}
                            </td>

                            <td>

                                <div class="d-flex justify-content-center gap-2">

                                    {{-- carga la categoria para editar --}}
                                    <a href="{{ route('categorias.index', [
                                            'editar' => $categoria->id,
                                            'filtro' => $filtro,
                                            'pagina' => $pagina
                                        ]) }}"
                                       class="btn btn-sm text-warning-emphasis"
                                       title="Editar categoría"
                                       aria-label="Editar categoría">

                                        <i class="bi bi-pencil-square fs-5"></i>

                                    </a>

                                    {{-- abre la confirmacion de desactivacion --}}
                                    <button type="button"
                                            class="btn btn-sm text-danger"
                                            title="Desactivar categoría"
                                            aria-label="Desactivar categoría"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEliminarCategoria"
                                            data-id="{{ $categoria->id }}">

                                        <i class="bi bi-trash fs-5"></i>

                                    </button>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                No se encontraron categorías registradas.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    {{-- paginacion de categorias --}}
    @if ($totalPaginas > 1)

        <nav class="d-flex justify-content-end mb-4"
             aria-label="Paginación de categorías">

            <ul class="pagination mb-0 gap-1">

                {{-- pagina anterior --}}
                <li class="page-item {{ $pagina <= 1 ? 'disabled' : '' }}">

                    <a class="page-link rounded"
                       href="{{ route('categorias.index', [
                           'pagina' => max(1, $pagina - 1),
                           'filtro' => $filtro
                       ]) }}"
                       aria-label="Página anterior">

                        <i class="bi bi-chevron-left"></i>

                    </a>

                </li>

                {{-- numeros de pagina --}}
                @for ($numero = 1; $numero <= $totalPaginas; $numero++)

                    <li class="page-item {{ $numero === $pagina ? 'active' : '' }}">

                        <a class="page-link rounded"
                           href="{{ route('categorias.index', [
                               'pagina' => $numero,
                               'filtro' => $filtro
                           ]) }}">
                            {{ $numero }}
                        </a>

                    </li>

                @endfor

                {{-- pagina siguiente --}}
                <li class="page-item {{ $pagina >= $totalPaginas ? 'disabled' : '' }}">

                    <a class="page-link rounded"
                       href="{{ route('categorias.index', [
                           'pagina' => min($totalPaginas, $pagina + 1),
                           'filtro' => $filtro
                       ]) }}"
                       aria-label="Página siguiente">

                        <i class="bi bi-chevron-right"></i>

                    </a>

                </li>

            </ul>

        </nav>

    @endif

    {{-- modales de categorias --}}
    @include('categorias.Ccrear')
    @include('categorias.Ceditar')
    @include('categorias.Celiminar')

@endsection

@section('scripts')

    <script>

        // envia el id seleccionado al modal de desactivacion
        const modalEliminar = document.getElementById('modalEliminarCategoria');

        modalEliminar.addEventListener('show.bs.modal', function (event) {

            const boton = event.relatedTarget;

            document.getElementById('eliminar_categoria_id').value =
                boton.dataset.id;

        });

        @if ($categoriaEditar)

            // abre el modal cuando el controlador carga una categoria
            const modalEditar = new bootstrap.Modal(
                document.getElementById('modalEditarCategoria')
            );

            modalEditar.show();

        @endif

    </script>

@endsection