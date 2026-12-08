{{-- reutiliza el layout compartido que carga bootstrap --}}
@extends('layouts.app')

{{-- define el titulo de la pestaña --}}
@section('title', 'Categorías')

@section('content')
        {{-- muestra el encabezado del listado --}}
        <h1 class="h3 mb-4">Categorías</h1>

        {{-- envia el filtro por nombre a la misma pagina --}}
        <form method="get" class="mb-4">
            <label for="filtro" class="form-label">Buscar categorías por nombre</label>

            <div class="input-group">
                <input type="search" id="filtro" name="filtro" class="form-control" value="{{ $filtro ?? '' }}">
                <button type="submit" class="btn btn-outline-primary">Buscar en la tabla</button>
            </div>

            <a href="{{ url()->current() }}" class="btn btn-outline-secondary mt-2">
                Mostrar todos
            </a>
        </form>

        {{-- muestra el selector cuando la vista recibe las cantidades permitidas --}}
        @if (!empty($cantidadesPermitidas))
            <form method="get" class="mb-4">
                {{-- conserva el filtro al cambiar la cantidad por pagina --}}
                <input type="hidden" name="filtro" value="{{ $filtro ?? '' }}">

                <label for="cantidad_categorias" class="form-label">
                    Categorías por página
                </label>

                {{-- genera las opciones recibidas y marca el limite actual --}}
                <div class="input-group">
                    <select id="cantidad_categorias" name="cantidad_categorias"
                            class="form-select">
                        @foreach ($cantidadesPermitidas as $opcion)
                            <option value="{{ $opcion }}"
                                    @selected((string) ($limite ?? '') === (string) $opcion)>
                                {{ $opcion }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-outline-primary">Seleccionar</button>
                </div>
            </form>
        @endif

        {{-- abre el formulario de creacion debajo de la tabla --}}
        <a class="btn btn-primary mb-3" href="{{ route('categorias.index', ['nuevo' => 1]) }}#crear">
            Nueva categoría
        </a>

        {{-- permite desplazar la tabla en pantallas pequeñas --}}
        <div class="table-responsive bg-white border rounded shadow-sm mb-3">
            <table class="table table-striped table-hover align-middle mb-0">
                {{-- conserva las columnas del proyecto uno --}}
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Días máximos de préstamo</th>
                        <th scope="col">Estado</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    {{-- genera una fila por cada categoria recibida --}}
                    @forelse ($Categorias ?? [] as $categoria)
                        <tr>
                            <td>{{ $categoria['id'] }}</td>
                            <td>{{ $categoria['nombre'] }}</td>
                            <td>{{ $categoria['dias_max_prestamo'] }}</td>

                            {{-- muestra el texto que corresponde al estado del registro --}}
                            <td>
                                @if ($categoria['eliminado_en'] === null)
                                    Activo
                                @else
                                    Inactivo
                                @endif
                            </td>

                            {{-- los botones se conectaran en una version posterior --}}
                            <td>
                                <button type="button" class="btn btn-sm btn-outline-primary" disabled>
                                    Editar
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger" disabled>
                                    Eliminar
                                </button>
                            </td>
                        </tr>
                    @empty
                        {{-- muestra el mensaje de lista vacia en las cinco columnas --}}
                        <tr>
                            <td colspan="5">No se encontraron categorías.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{-- muestra la paginacion cuando la vista recibe la pagina actual y el total --}}
    @if (isset($pagina, $totalPaginas))
        <nav class="d-flex gap-3 mb-4"
             aria-label="Páginas de categorías">

            {{-- conserva el filtro al retroceder --}}
            @if ($pagina > 1)
                <a href="{{ url()->query(url()->current(), [
            'pagina' => $pagina - 1,
            'filtro' => $filtro ?? '',
        ]) }}">
                    Anterior
                </a>
            @endif

            <span>Página {{ $pagina }} de {{ $totalPaginas }}</span>

            {{-- conserva el filtro al avanzar --}}
            @if ($pagina < $totalPaginas)
                <a href="{{ url()->query(url()->current(), [
            'pagina' => $pagina + 1,
            'filtro' => $filtro ?? '',
        ]) }}">
                    Siguiente
                </a>
            @endif
        </nav>
    @endif

    @if (session('status'))
        <p class="alert alert-success" role="status">{{ session('status') }}</p>
    @endif

    {{-- muestra el formulario cuando se pulsa nueva categoria --}}
    @if ($mostrar)
        <section id="crear" class="bg-white border rounded shadow-sm p-4 mb-4">
            <h2 class="h5 mb-3">Crear categoría</h2>

            <form method="post" action="{{ route('categorias.procesar') }}">
                @csrf
                <input type="hidden" name="accion" value="crear">

                <div class="mb-3">
                    <label for="crear_nombre" class="form-label">Nombre</label>
                    <input id="crear_nombre" name="nombre" class="form-control"
                           maxlength="50" value="{{ old('nombre') }}" required>
                    @error('nombre')
                        <p class="text-danger mb-0">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="crear_dias" class="form-label">Días máximos de préstamo</label>
                    <input id="crear_dias" name="dias_max_prestamo" type="number"
                           class="form-control" min="1" max="2147483647" step="1"
                           value="{{ old('dias_max_prestamo') }}" required>
                    @error('dias_max_prestamo')
                        <p class="text-danger mb-0">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Crear categoría</button>
            </form>
        </section>
    @endif

@endsection
