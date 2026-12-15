    {{-- tabla de dispositivos reservados --}}
    <div class="card shadow-sm mb-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Préstamo</th>
                        <th scope="col">Usuario</th>
                        <th scope="col">Código</th>
                        <th scope="col">Dispositivo</th>
                        <th scope="col">Inicio</th>
                        <th scope="col">Fin</th>
                        <th scope="col">Estado</th>
                        <th scope="col">Devolución</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($resultados as $resultado)
                        <tr>
                            <td>{{ $resultado->prestamo_id }}</td>
                            <td>{{ $resultado->usuario }}</td>
                            <td>{{ $resultado->codigo }}</td>
                            <td>{{ $resultado->equipo }}</td>
                            <td>{{ $resultado->fecha_inicio }}</td>
                            <td>{{ $resultado->fecha_fin }}</td>
                            <td>{{ $resultado->estado }}</td>
                            <td>{{ $resultado->fecha_devolucion ?? 'Pendiente' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">No se encontraron dispositivos reservados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
<div class="d-print-none">
    {{-- conserva los filtros en la paginacion --}}
    {{ $resultados->links() }}
</div>

