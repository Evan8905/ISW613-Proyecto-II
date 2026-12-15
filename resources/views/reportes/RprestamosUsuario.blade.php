@extends('layouts.app')

@section('title', 'Dispositivos reservados por usuario')

@section('content')

    {{-- encabezado del reporte --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="mb-0">Dispositivos reservados por usuario</h2>

        <div class="d-flex gap-2 d-print-none">

            {{-- imprimir reporte --}}
            <button type="button"
                class="btn btn-outline-secondary"
                onclick="window.print()">

                <i class="bi bi-printer"></i>
                Imprimir

            </button>

            {{-- exportar reporte CSV --}}
            <a href="{{ route('reportes.reservas-usuario', array_merge(request()->except(['page', 'formato']), ['formato' => 'csv'])) }}"
                class="btn btn-outline-success">

                <i class="bi bi-filetype-csv"></i>
                Exportar CSV

            </a>

            {{-- navegar al reporte de mayor uso --}}
            <a href="{{ route('reportes.mayor-uso') }}"
                class="btn btn-outline-primary">

                Dispositivos de mayor uso

            </a>

        </div>

    </div>

    {{-- informacion visible durante la impresion --}}
    <div class="d-none d-print-block mb-3">

        <p class="mb-1">
            <strong>Fecha inicial:</strong>
            {{ $fechaInicio ?? 'Sin especificar' }}
        </p>

        <p class="mb-1">
            <strong>Fecha final:</strong>
            {{ $fechaFin ?? 'Sin especificar' }}
        </p>

        <p class="mb-1">
            <strong>Fecha de impresión:</strong>
            {{ now()->format('d/m/Y H:i') }}
        </p>

    </div>

    {{-- muestra los errores de los filtros --}}
    @if ($errors->any())

        <div class="alert alert-danger d-print-none">

            <ul class="mb-0">

                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>

        </div>

    @endif

    {{-- muestra los filtros del reporte --}}
    <div class="d-print-none">

        @include('reportes.Rfiltros', [
            'ruta' => 'reportes.reservas-usuario',
            'mostrarUsuarios' => true
        ])

    </div>

    {{-- muestra la tabla del reporte --}}
    @include('reportes.Rtabla')

@endsection