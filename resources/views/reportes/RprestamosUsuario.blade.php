@extends('layouts.app')

@section('title', 'Dispositivos reservados por usuario')

@section('content')

    {{-- encabezado del reporte --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="mb-0">Dispositivos reservados por usuario</h2>

        <a href="{{ route('reportes.mayor-uso') }}"
            class="btn btn-outline-primary">
            Dispositivos de mayor uso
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
        'ruta' => 'reportes.reservas-usuario',
        'mostrarUsuarios' => true
    ])

    {{-- muestra la tabla del reporte --}}
    @include('reportes.Rtabla')

@endsection