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
        <input type="search" id="filtro" name="filtro" class="form-control mb-2" value="{{ $filtro ?? '' }}">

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
            <select id="cantidad_proveedores" name="cantidad_proveedores" class="form-select w-auto mb-2">
                @foreach ($cantidadesPermitidas as $opcion)
                    <option value="{{ $opcion }}" @selected((string) ($limite ?? '') === (string) $opcion)>
                        {{ $opcion }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-primary">Seleccionar</button>
        </form>
    @endif

    {{-- abre el formulario de creacion debajo de la tabla --}}
    <a class="btn btn-primary mb-3" href="{{ route('proveedores.index', ['nuevo' => 1]) }}#crear">
        Nuevo proveedor
    </a>

    {{-- permite desplazar la tabla en pantallas pequeñas --}}
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            {{-- muestra los campos del enunciado --}}
            <thead>
                <tr>
                    <th scope="col">Nombre</th>
                    <th scope="col">Información de contacto</th>
                    <th scope="col">Información general</th>
                    <th scope="col">Acciones</th>
                </tr>
            </thead>



            <tbody>
                {{-- genera una fila por cada proveedor recibido --}}
                @forelse ($Proveedores ?? [] as $proveedor)
                    <tr>
                        <td>{{ $proveedor['nombre'] }}</td>
                        <td>{{ $proveedor['contacto'] }}</td>
                        <td>{{ $proveedor['informacion_general'] }}</td>

                        {{-- abre el formulario con los datos del proveedor seleccionado --}}
                        <td>
                            <a class="btn btn-sm btn-outline-primary"
                                href="{{ route('proveedores.index', ['editar' => $proveedor['id']]) }}#crear">
                                Editar
                            </a>

                            {{-- pide confirmacion antes de enviar la baja --}}
                            <form method="post" action="{{ route('proveedores.procesar') }}"
                                  class="d-inline" onsubmit="return confirm('¿Desactivar este proveedor?')">
                                @csrf
                                <input type="hidden" name="accion" value="eliminar">
                                <input type="hidden" name="id" value="{{ $proveedor['id'] }}">
                                <button type="submit" class="btn btn-sm btn-outline-danger">Desactivar</button>
                            </form>
                        </td>

                    </tr>
                @empty
                    {{-- muestra el estado vacio cuando no se reciben proveedores --}}
                    <tr>
                        <td colspan="4">No se encontraron proveedores.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- muestra los enlaces cuando hay mas de una pagina --}}
    {{ $Proveedores->links('pagination::bootstrap-5') }}

    @if (session('status'))
        <p class="alert alert-success" role="status">{{ session('status') }}</p>
    @endif

    @error('id')
        <p class="alert alert-danger" role="alert">{{ $message }}</p>
    @enderror

    {{-- esto es nuevo, el mismo formulario sirve para crear o editar una proveedor --}}
    @if ($mostrar || $proveedorEditar)
        <section id="crear" class="bg-white border rounded shadow-sm p-4 mb-4">
            <h2 class="h5 mb-3">{{ $proveedorEditar ? 'Editar proveedor' : 'Crear proveedor' }}</h2>

            <form method="post" action="{{ route('proveedores.procesar') }}">
                @csrf
                @if ($proveedorEditar)
                    <input type="hidden" name="accion" value="actualizar">
                    <input type="hidden" name="id" value="{{ $proveedorEditar->id }}">
                @else
                    <input type="hidden" name="accion" value="crear">
                @endif

                <div class="mb-3">
                    <label for="crear_nombre" class="form-label">Nombre</label>
                    <input id="crear_nombre" name="nombre" class="form-control" maxlength="150"
                        value="{{ old('nombre', $proveedorEditar?->nombre) }}" required>
                    @error('nombre')
                        <p class="text-danger mb-0">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="contacto" class="form-label">Contacto</label>
                    <input id="contacto" name="contacto" class="form-control" maxlength="255"
                        value="{{ old('contacto', $proveedorEditar?->contacto) }}" required>
                    @error('contacto')
                        <p class="text-danger mb-0">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="informacion_general" class="form-label">Información general</label>
                    <textarea id="informacion_general" name="informacion_general" class="form-control"
                        rows="3">{{ old('informacion_general', $proveedorEditar?->informacion_general) }}</textarea>
                    @error('informacion_general')
                        <p class="text-danger mb-0">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    {{ $proveedorEditar ? 'Guardar cambios' : 'Crear proveedor' }}
                </button>
                <a class="btn btn-link" href="{{ route('proveedores.index') }}">Cancelar</a>
            </form>
        </section>
    @endif

@endsection