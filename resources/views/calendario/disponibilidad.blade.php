{{-- muestra la disponibilidad del equipo --}}
@if ($ocupado)

    <span class="text-danger">
        Ocupado
    </span>

@else

    {{-- abre prestamos con el equipo y la fecha seleccionados --}}
    <a href="{{ route('prestamos.index', [
            'equipo_id' => $equipoId,
            'fecha' => $fecha
        ]) }}"
       class="text-success">

        Disponible

    </a>

@endif
