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
        'fecha' => $inicioSemana->copy()->subWeek()->format('Y-m-d')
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
        'fecha' => $inicioSemana->copy()->addWeek()->format('Y-m-d')
    ]) }}" class="btn btn-outline-primary">
            Semana siguiente
        </a>

    </div>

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

                                    @if ($ocupados[$equipo->id][$dia->format('Y-m-d')])

                                        <span class="text-danger">
                                            Ocupado
                                        </span>

                                    @else

                                        <span class="text-success">
                                            Disponible
                                        </span>

                                    @endif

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