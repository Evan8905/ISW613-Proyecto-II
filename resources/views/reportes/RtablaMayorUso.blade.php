{{-- tabla de dispositivos de mayor uso --}}
<div class="card shadow-sm mb-4">

    <div class="table-responsive">

        <table class="table table-hover align-middle mb-0">

            <thead class="table-light">

                <tr>
                    <th scope="col">Código</th>
                    <th scope="col">Dispositivo</th>
                    <th scope="col">Categoría</th>
                    <th scope="col" class="text-center">Solicitudes</th>
                </tr>

            </thead>

            <tbody>

                @forelse ($resultados as $resultado)

                    <tr>

                        <td>{{ $resultado->codigo }}</td>

                        <td>{{ $resultado->equipo }}</td>

                        <td>{{ $resultado->categoria }}</td>

                        <td class="text-center">
                            {{ $resultado->total_solicitudes }}
                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="4" class="text-center text-muted py-4">
                            No se encontraron solicitudes de dispositivos.
                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

{{-- conserva los filtros en la paginacion --}}
<div class="d-print-none">

    {{ $resultados->links() }}

</div>