@extends('layouts.app')

@section('title', 'Dispositivos de mayor uso')

@section('content')

    {{-- encabezado del reporte --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="mb-0">Dispositivos de mayor uso</h2>

        <a href="{{ route('reportes.reservas-usuario') }}"
            class="btn btn-outline-primary">
            Reservas por usuario
        </a>

    </div>

    {{-- muestra los errores de los filtros --}}
    @if ($errors->any())

        <div class="alert alert-danger">

            <ul class="mb-0">

                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>

        </div>

    @endif

    {{-- muestra los filtros del reporte --}}
    @include('reportes.Rfiltros', [
        'ruta' => 'reportes.mayor-uso',
        'mostrarUsuarios' => false
    ])

    {{-- muestra la tabla del reporte --}}
    @include('reportes.RtablaMayorUso')

@endsection