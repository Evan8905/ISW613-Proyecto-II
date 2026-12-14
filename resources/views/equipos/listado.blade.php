@extends('layouts.app')

@section('title', 'Gestión de equipos')

@section('content')
    {{-- Encabezado del módulo --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="mb-0">Gestión de equipos</h2>

        <button type="button"
            class="btn btn-primary"
            data-bs-toggle="modal"
            data-bs-target="#modalCrearEquipo">
            Nuevo equipo
        </button>

    </div>
    {{-- Filtros de búsqueda --}}
    <div class="row g-2 mb-4">

        {{-- Buscador --}}
        <div class="col-12 col-md-7">

            <div class="input-group">

                <span class="input-group-text bg-white">
                    <i class="bi bi-search"></i>
                </span>

                <input type="search"
                       class="form-control"
                       id="buscar"
                       name="buscar"
                       aria-label="Buscar equipo"
                       placeholder="Buscar por código o nombre...">

            </div>

        </div>
         {{-- Filtro de categorías --}}
          <div class="col-12 col-md-3">

            <select class="form-select"
                    id="filtro_categoria_id"
                    name="categoria_id"
                    aria-label="Filtrar por categoría">

                <option value="">Todas las categorías</option>
                {{-- Cargar las categorías disponibles desde la base de datos --}}
                @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id }}">
                        {{ $categoria->nombre }}
                    </option>
                @endforeach

            </select>

        </div>

        {{-- Botón buscar --}}
        <div class="col-12 col-md-2">

            <button type="button"
                    class="btn btn-primary w-100">
                Buscar
            </button>

        </div>

    </div>


    {{-- Tabla de equipos --}}
    <div class="card shadow-sm mb-4">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">

                    <tr>
                        <th scope="col">Imagen</th>
                        <th scope="col">Código</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Categoría</th>
                        <th scope="col">Estado</th>
                        <th scope="col" class="text-center">
                            Acciones
                        </th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($equipos as $equipo)

                        <tr>

                            {{-- Imagen temporal --}}
                            <td>
                                <span class="d-inline-flex align-items-center justify-content-center bg-light rounded p-3">

                                    <i class="bi bi-image fs-4 text-secondary"></i>

                                </span>
                            </td>

                            {{-- Código del equipo --}}
                            <td>{{ $equipo->codigo }}</td>

                            {{-- Nombre del equipo --}}
                            <td>{{ $equipo->nombre }}</td>

                            {{-- Nombre de la categoría asociada --}}
                            <td>{{ $equipo->categoria?->nombre ?? 'Sin categoría' }}</td>

                            {{-- Estado actual del equipo --}}
                            <td>{{ $equipo->estado }}</td>

                            {{-- Acciones --}}
                            <td>

                                <div class="d-flex justify-content-center gap-2">

                                    {{-- Consultar --}}
                                    <button type="button"
                                            class="btn btn-sm text-primary"
                                            title="Consultar equipo"
                                            aria-label="Consultar equipo"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalDetalleEquipo"
                                            data-id="{{ $equipo->id }}"
                                            data-codigo="{{ $equipo->codigo }}"
                                            data-nombre="{{ $equipo->nombre }}"
                                            data-categoria="{{ $equipo->categoria?->nombre ?? 'Sin categoría' }}"
                                            data-estado="{{ $equipo->estado }}">

                                        <i class="bi bi-eye fs-5"></i>

                                    </button>

                                    {{-- Editar --}}
                                    <button type="button"
                                            class="btn btn-sm text-warning-emphasis"
                                            title="Editar equipo"
                                            aria-label="Editar equipo"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEditarEquipo"
                                            data-id="{{ $equipo->id }}"
                                            data-codigo="{{ $equipo->codigo }}"
                                            data-nombre="{{ $equipo->nombre }}"
                                            data-categoria-id="{{ $equipo->categoria_id }}"
                                            data-estado="{{ $equipo->estado }}"
                                            data-version="{{ $equipo->version }}"
                                            data-url="{{ route('equipos.update', $equipo->id) }}">

                                        <i class="bi bi-pencil-square fs-5"></i>

                                    </button>

                                    {{-- Eliminar --}}
                                    <button type="button"
                                            class="btn btn-sm text-danger"
                                            title="Eliminar equipo"
                                            aria-label="Eliminar equipo"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEliminarEquipo"
                                            data-id="{{ $equipo->id }}"
                                            data-url="{{ route('equipos.destroy', $equipo->id) }}">

                                        <i class="bi bi-trash fs-5"></i>

                                    </button>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6"
                                class="text-center text-muted py-4">

                                No se encontraron equipos registrados.

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>
    {{-- Contador y paginación --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

        <span class="text-muted">
           {{--  Mostrando 1 a 4 de 24 equipos--}}
        </span>

        <nav aria-label="Paginación de equipos">

            <ul class="pagination mb-0 gap-1">

                <li class="page-item disabled">
                    <button type="button"
                            class="page-link rounded"
                            aria-label="Página anterior"
                            disabled>

                        <i class="bi bi-chevron-left"></i>

                    </button>
                </li>

                <li class="page-item active">
                    <span class="page-link rounded"
                          aria-current="page">
                        1
                    </span>
                </li>

                <li class="page-item">
                    <button type="button"
                            class="page-link rounded">
                        2
                    </button>
                </li>

                <li class="page-item">
                    <button type="button"
                            class="page-link rounded">
                        3
                    </button>
                </li>

                <li class="page-item">
                    <button type="button"
                            class="page-link rounded"
                            aria-label="Página siguiente">

                        <i class="bi bi-chevron-right"></i>

                    </button>
                </li>

            </ul>

        </nav>

    </div>

{{-- Modal de registro de equipos --}}
@include('equipos.crear')
@include('equipos.editar')
@include('equipos.detalle')
@include('equipos.eliminar')

@endsection


@section('scripts')

<script>

    // Modal de edición
    const modalEditar = document.getElementById('modalEditarEquipo');

    modalEditar.addEventListener('show.bs.modal', function (event) {

        const boton = event.relatedTarget;

        // Asignar la ruta de actualización del equipo seleccionado.
        document.getElementById('formEditarEquipo').action =
            boton.dataset.url;

        // Cargar la versión actual para controlar la concurrencia.
        document.getElementById('editar_version').value =
            boton.dataset.version;

        document.getElementById('editar_codigo').value =
            boton.dataset.codigo;

        document.getElementById('editar_nombre').value =
            boton.dataset.nombre;

        // Seleccionar la categoría actual del equipo.
        document.getElementById('editar_categoria_id').value =
            boton.dataset.categoriaId;

        document.getElementById('editar_estado').value =
            boton.dataset.estado;

        document.getElementById('editar_imagenes').value = '';

    });

    // Modal de detalle
    const modalDetalle = document.getElementById('modalDetalleEquipo');

    modalDetalle.addEventListener('show.bs.modal', function (event) {

        const boton = event.relatedTarget;

        document.getElementById('detalle_codigo').textContent =
            boton.dataset.codigo;

        document.getElementById('detalle_nombre').textContent =
            boton.dataset.nombre;

        document.getElementById('detalle_categoria').textContent =
            boton.dataset.categoria;

        document.getElementById('detalle_estado').textContent =
            boton.dataset.estado;

    });

    // Modal de eliminación.
    const modalEliminar = document.getElementById('modalEliminarEquipo');

    modalEliminar.addEventListener('show.bs.modal', function (event) {

        const boton = event.relatedTarget;

        // Asignar la ruta del equipo que se desea eliminar.
        document.getElementById('formEliminarEquipo').action =
            boton.dataset.url;
    });

</script>

@endsection