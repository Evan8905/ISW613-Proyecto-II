{{-- reutiliza el layout compartido que carga bootstrap --}}
@extends('layouts.app')

{{-- define el titulo de la pestaña --}}
@section('title', 'Categorías')

@section('content')
    {{-- muestra el encabezado del listado --}}
    <h1>Categorías</h1>
    <p>Lista de categorías</p>
    <hr>

    {{-- envia el filtro por nombre a la misma pagina --}}
    <form method="get" class="mb-3">
        <label for="filtro" class="form-label">Buscar categorías por nombre</label>

        {{-- conserva el filtro recibido al volver a mostrar la pagina --}}
        <input type="search" id="filtro" name="filtro"
               class="form-control mb-2" value="{{ $filtro ?? '' }}">

        <button type="submit" class="btn btn-primary">Buscar en la tabla</button>

        {{-- vuelve a la pagina actual sin los parametros de busqueda --}}
        <a href="{{ url()->current() }}" class="btn btn-outline-secondary">
            Mostrar todos
        </a>
    </form>

    {{-- muestra el selector cuando la vista recibe las cantidades permitidas --}}
    @if (!empty($cantidadesPermitidas))
        <form method="get" class="mb-3">
            {{-- conserva el filtro al cambiar la cantidad por pagina --}}
            <input type="hidden" name="filtro" value="{{ $filtro ?? '' }}">

            <label for="cantidad_categorias" class="form-label">
                Categorías por página
            </label>

            {{-- genera las opciones recibidas y marca el limite actual --}}
            <select id="cantidad_categorias" name="cantidad_categorias"
                    class="form-select w-auto mb-2">
                @foreach ($cantidadesPermitidas as $opcion)
                    <option value="{{ $opcion }}"
                            @selected((string) ($limite ?? '') === (string) $opcion)>
                        {{ $opcion }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-primary">Seleccionar</button>
        </form>
    @endif

    {{-- permite desplazar la tabla en pantallas pequeñas --}}
    <div class="table-responsive">
        <table class="table table-striped align-middle">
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
                            <button type="button" class="btn btn-sm btn-warning" disabled>
                                Editar
                            </button>
                            <button type="button" class="btn btn-sm btn-danger" disabled>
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
@endsection