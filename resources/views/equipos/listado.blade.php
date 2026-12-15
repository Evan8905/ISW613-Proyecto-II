@extends('layouts.app')

@section('title', 'Gestión de equipos')

@section('content')

    {{-- Mensajes de éxito --}}
    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">

            {{ session('status') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Cerrar">
            </button>

        </div>
    @endif

    {{-- Mensajes de error --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">

            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Cerrar">
            </button>

        </div>
    @endif
    {{-- Encabezado del módulo --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="mb-0">Gestión de equipos</h2>
        {{-- Mostrar el botón únicamente si tiene permiso de gestión --}}
        @can('gestionar-equipos')
            <button type="button"
                class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#modalCrearEquipo">
                Nuevo equipo
            </button>
        @endcan
    </div>
    {{-- Formulario de búsqueda y filtros de equipos --}}
    <form action="{{ route('equipos.index') }}"
        method="GET"
        class="row g-2 mb-4">

        {{-- Buscador --}}
        <div class="col-12 col-md-5">

            <div class="input-group">

                <span class="input-group-text bg-white">
                    <i class="bi bi-search"></i>
                </span>

                <input type="search"
                       class="form-control"
                       id="buscar"
                       name="buscar"
                       aria-label="Buscar equipo"
                       value="{{ $buscar }}"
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
                    <option value="{{ $categoria->id }}"
                         @selected((string) $categoriaId === (string) $categoria->id)>
                        {{ $categoria->nombre }}
                    </option>
                @endforeach

            </select>

        </div>
        {{-- Selector de cantidad de registros por página --}}
        <div class="col-12 col-md-2">

            <select class="form-select"
                    id="cantidad_equipos"
                    name="cantidad_equipos"
                    aria-label="Registros por página">

                @foreach ([5, 10, 20] as $opcion)
                    <option value="{{ $opcion }}"
                        @selected((int) $cantidad === $opcion)>
                        {{ $opcion }} registros
                    </option>
                @endforeach

            </select>

        </div>

        {{-- Botón buscar --}}
        <div class="col-12 col-md-2">

            <button type="submit"
                    class="btn btn-primary w-100">
                Buscar
            </button>

        </div>

    </form>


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

                            {{-- Imagen principal del equipo --}}
                            <td>
                                <span class="d-inline-flex align-items-center justify-content-center bg-light rounded p-1"
                                      style="width: 60px; height: 60px;">

                                    @if ($equipo->imagenes->isNotEmpty())
                                        <img
                                            src="{{ route('equipos.imagenes.show', $equipo->imagenes->first()->id) }}"
                                            alt="{{ $equipo->nombre }}"
                                            class="rounded border"
                                            style="width: 50px; height: 50px; object-fit: cover;"
                                        >
                                    @else
                                        <i class="bi bi-image text-secondary fs-3"></i>
                                    @endif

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
                                            data-estado="{{ $equipo->estado }}"
                                            data-imagenes="{{ $equipo->imagenes->map(fn ($imagen) => route('equipos.imagenes.show', $imagen->id))->toJson() }}">

                                        <i class="bi bi-eye fs-5"></i>

                                    </button>
                                @can('gestionar-equipos')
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
                                            data-imagenes="{{ $equipo->imagenes->map(fn ($imagen) => [
                                                'id' => $imagen->id,
                                                'url' => route('equipos.imagenes.show', $imagen->id)
                                            ])->toJson() }}"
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
                                @endcan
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
    {{-- Contador y paginación dinámica --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

        {{-- Paginación dinámica de equipos --}}
        <div class="w-100">
            {{ $equipos->links('pagination::bootstrap-5') }}
        </div>

    </div>

{{-- Modales para gestionar equipos --}}
@can('gestionar-equipos')
    @include('equipos.crear')
    @include('equipos.editar')
    @include('equipos.eliminar')
@endcan

{{-- Modal de consulta de equipos --}}
@include('equipos.detalle')

@endsection


@section('scripts')

<script>

    // Modal de edición
    const modalEditar = document.getElementById('modalEditarEquipo');

    modalEditar?.addEventListener('show.bs.modal', function (event) {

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
        // Recuperar las imágenes actuales del equipo.
        const imagenes = JSON.parse(boton.dataset.imagenes || '[]');

        const contenedor = document.getElementById('editar_imagenes_actuales');
        const sinImagenes = document.getElementById('editar_sin_imagenes');

        // Limpiar las imágenes del equipo anterior.
        contenedor.replaceChildren();

        // Mostrar el mensaje únicamente si no existen imágenes.
        sinImagenes.classList.toggle('d-none', imagenes.length > 0);

        // Mostrar las imágenes existentes.
        imagenes.forEach(imagen => {

            const columna = document.createElement('div');
            columna.className = 'col-6 col-md-3';

            const tarjeta = document.createElement('div');
            tarjeta.className = 'border rounded p-2 text-center';

            const img = document.createElement('img');

            img.src = imagen.url;
            img.alt = 'Imagen del equipo';
            img.className = 'img-fluid rounded';
            img.style.width = '100%';
            img.style.height = '120px';
            img.style.objectFit = 'contain';
            
            tarjeta.appendChild(img);

            // Botón para eliminar la imagen.
            const botonEliminar = document.createElement('button');

            botonEliminar.type = 'button';
            botonEliminar.className = 'btn btn-outline-danger btn-sm w-100 mt-2';
            botonEliminar.innerHTML = '<i class="bi bi-trash"></i> Eliminar';

            // Marcar la imagen para su eliminación.
            botonEliminar.addEventListener('click', function () {

                if (!confirm('¿Está seguro que desea eliminar esta imagen?')) {
                    return;
                }

                const input = document.createElement('input');

                input.type = 'hidden';
                input.name = 'imagenes_eliminar[]';
                input.value = imagen.id;

                contenedor.appendChild(input);

                columna.remove();

                // Mostrar mensaje si no quedan imágenes visibles.
                sinImagenes.classList.toggle(
                    'd-none',
                    contenedor.querySelector('img') !== null
                );
            });

            tarjeta.appendChild(botonEliminar);
            columna.appendChild(tarjeta);
            contenedor.appendChild(columna);
        });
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

        // Recuperar las imágenes del equipo seleccionado.
        const imagenes = JSON.parse(boton.dataset.imagenes || '[]');

        // Obtener los elementos del carrusel.
        const carrusel = document.getElementById('carruselDetalleEquipo');
        const contenedor = document.getElementById('detalle_carrusel_imagenes');
        const sinImagenes = document.getElementById('detalle_sin_imagenes');

        // Reiniciar el carrusel anterior.
        bootstrap.Carousel.getInstance(carrusel)?.dispose();
        contenedor.replaceChildren();

        // Mostrar u ocultar el carrusel según existan imágenes.
        carrusel.classList.toggle('d-none', imagenes.length === 0);
        sinImagenes.classList.toggle('d-none', imagenes.length > 0);

        // Agregar las imágenes al carrusel.
        imagenes.forEach((ruta, indice) => {

            const item = document.createElement('div');

            item.className = 'carousel-item';

            if (indice === 0) {
                item.classList.add('active');
            }

            const imagen = document.createElement('img');

            imagen.src = ruta;
            imagen.alt = `Imagen ${indice + 1} del equipo`;
            imagen.className = 'd-block w-100';
            imagen.style.height = '280px';
            imagen.style.objectFit = 'contain';

            item.appendChild(imagen);
            contenedor.appendChild(item);
        });

        // Mostrar los controles únicamente si hay varias imágenes.
        carrusel.querySelectorAll(
            '.carousel-control-prev, .carousel-control-next'
        ).forEach(control => {
            control.classList.toggle('d-none', imagenes.length <= 1);
        });

    });

    // Modal de eliminación.
    const modalEliminar = document.getElementById('modalEliminarEquipo');

    modalEliminar?.addEventListener('show.bs.modal', function (event) {

        const boton = event.relatedTarget;

        // Asignar la ruta del equipo que se desea eliminar.
        document.getElementById('formEliminarEquipo').action =
            boton.dataset.url;
    });

</script>

@endsection