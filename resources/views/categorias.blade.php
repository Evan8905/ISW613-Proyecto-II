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
                                @if ((int) $categoria['active'] === 1)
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

@endsection
