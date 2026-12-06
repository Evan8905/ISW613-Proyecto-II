{{-- reutiliza el layout que carga bootstrap --}}
@extends('layouts.app')

{{-- define el titulo de la pestaña --}}
@section('title', 'Proveedores')

@section('content')
    {{-- conserva el encabezado de la primera version --}}
    <h1>Proveedores</h1>
    <p>Lista de proveedores de equipos</p>
    <hr>

    {{-- permite desplazar la tabla en pantallas pequeñas --}}
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            {{-- muestra los campos solicitados en el enunciado --}}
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
@endsection