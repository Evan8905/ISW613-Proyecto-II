{{-- reutiliza el layout que carga bootstrap --}}
@extends('layouts.app')

{{-- define el titulo de la pestaña --}}
@section('title', 'Categorías')

@section('content')
    {{-- conserva el encabezado de la primera version --}}
    <h1>Categorías</h1>
    <p>Lista de categorías</p>
    <hr>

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
                {{-- cada fila usa los datos recibidos en categorias --}}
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
                    {{-- ocupa las cinco columnas cuando no hay registros --}}
                    <tr>
                        <td colspan="5">No se encontraron categorías.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection