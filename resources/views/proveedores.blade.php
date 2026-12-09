{{-- reutiliza el layout compartido que carga bootstrap --}}
@extends('layouts.app')

{{-- define el titulo de la pestaña --}}
@section('title', 'Proveedores')

@section('content')
    {{-- muestra el encabezado del listado --}}
    <h1>Proveedores</h1>
    <p>Lista de proveedores de equipos</p>
    <hr>

    {{-- envia el filtro por nombre a la misma pagina --}}
    <form method="get" class="mb-3">
        <label for="filtro" class="form-label">Buscar proveedores por nombre</label>

        {{-- conserva el texto de la busqueda anterior --}}
        <input type="search" id="filtro" name="filtro"
               class="form-control mb-2" value="{{ $filtro ?? '' }}">

        <button type="submit" class="btn btn-primary">Buscar en la tabla</button>

        {{-- abre la pagina sin los parametros de busqueda --}}
        <a href="{{ url()->current() }}" class="btn btn-outline-secondary">
            Mostrar todos
        </a>
    </form>

    {{-- muestra el selector cuando se reciben las cantidades permitidas --}}
    @if (!empty($cantidadesPermitidas))
        <form method="get" class="mb-3">
            {{-- conserva el filtro al cambiar la cantidad por pagina --}}
            <input type="hidden" name="filtro" value="{{ $filtro ?? '' }}">

            <label for="cantidad_proveedores" class="form-label">
                Proveedores por página
            </label>

            {{-- genera las opciones recibidas y marca el limite actual --}}
            <select id="cantidad_proveedores" name="cantidad_proveedores"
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
            {{-- muestra los campos del enunciado --}}
            <thead>
                <tr>
                    <th scope="col">Nombre</th>
                    <th scope="col">Información de contacto</th>
                    <th scope="col">Información general</th>
                </tr>
            </thead>

            <tbody>
                {{-- genera una fila por cada proveedor recibido --}}
                @forelse ($Proveedores ?? [] as $proveedor)
                    <tr>
                        <td>{{ $proveedor['nombre'] }}</td>
                        <td>{{ $proveedor['contacto'] }}</td>
                        <td>{{ $proveedor['informacion_general'] }}</td>
                    </tr>
                @empty
                    {{-- muestra el estado vacio cuando no se reciben proveedores --}}
                    <tr>
                        <td colspan="3">No se encontraron proveedores.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
<<<<<<< HEAD
=======
    
>>>>>>> DEV
@endsection