@extends('layouts.app')

@section('title', 'Calendario de disponibilidad')

@section('content')

    {{-- encabezado del calendario --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="mb-0">Calendario de disponibilidad</h2>

    </div>

    {{-- navegacion entre semanas --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        {{-- abre la semana anterior --}}
        <a href="{{ route('calendario.index', [
        'fecha' => $inicioSemana->copy()->subWeek()->format('Y-m-d'),
        'categoria_id' => $categoriaId
    ]) }}" class="btn btn-outline-primary">
            Semana anterior
        </a>

        {{-- muestra el periodo consultado --}}
        <span>
            Semana del {{ $inicioSemana->format('d/m/Y') }}
            al {{ $finSemana->format('d/m/Y') }}
        </span>

        {{-- abre la semana siguiente --}}
        <a href="{{ route('calendario.index', [
        'fecha' => $inicioSemana->copy()->addWeek()->format('Y-m-d'),
        'categoria_id' => $categoriaId
    ]) }}" class="btn btn-outline-primary">
            Semana siguiente
        </a>

    </div>

    {{-- filtro por categoria --}}
    <form action="{{ route('calendario.index') }}" method="get" class="row g-2 mb-4">

        {{-- conserva la semana que se esta consultando --}}
        <input type="hidden" name="fecha" value="{{ $inicioSemana->format('Y-m-d') }}">

        <div class="col-12 col-md-4">

            <label for="categoria_id" class="form-label">
                Categoría
            </label>

            <select id="categoria_id" name="categoria_id" class="form-select">

                <option value="">Todas las categorías</option>

                @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id }}" @selected((string) $categoriaId === (string) $categoria->id)>
                        {{ $categoria->nombre }}
                    </option>
                @endforeach

            </select>

        </div>

        <div class="col-12 col-md-2 d-flex align-items-end">

            <button type="submit" class="btn btn-primary w-100">
                Filtrar
            </button>

        </div>

    </form>

    {{-- tabla de equipos y dias --}}
    <div class="card shadow-sm">

        <div class="table-responsive">

            <table class="table table-bordered text-center align-middle mb-0">

                <thead class="table-light">

                    <tr>
                        <th scope="col">Equipo</th>

                        @foreach ($dias as $dia)
                            <th scope="col">
                                {{ $dia->format('d/m/Y') }}
                            </th>
                        @endforeach
                    </tr>

                </thead>

                <tbody>

                    {{-- muestra una fila por cada equipo --}}
                    @forelse ($equipos as $equipo)

                        <tr>

                            <td>
                                {{ $equipo->codigo }} - {{ $equipo->nombre }}
                            </td>

                            {{-- muestra la disponibilidad de cada dia --}}
                            @foreach ($dias as $dia)

                                <td>

                                    @include('calendario.disponibilidad', [
                                    'ocupado' => $ocupados[$equipo->id][$dia->format('Y-m-d')],
                                    'equipoId' => $equipo->id,
                                    'fecha' => $dia->format('Y-m-d')])

                                </td>

                            @endforeach

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center text-muted">
                                No hay equipos registrados.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


@endsection