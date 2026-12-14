@extends('layouts.app')

@section('title', 'Calendario de disponibilidad')

@section('content')

    {{-- encabezado del calendario --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="mb-0">Calendario de disponibilidad</h2>

    </div>

     {{-- muestra el periodo consultado --}}
    <p>
        Semana del {{ $inicioSemana->format('d/m/Y') }}
        al {{ $finSemana->format('d/m/Y') }}
    </p>

@endsection