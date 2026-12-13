{{-- modal de edicion de proveedores --}}
@if ($proveedorEditar)
    <div class="modal fade"
         id="modalEditarProveedor"
         tabindex="-1"
         aria-labelledby="modalEditarProveedorLabel"
         aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">

            <div class="modal-content">

                {{-- encabezado del modal --}}
                <div class="modal-header">

                    <h5 class="modal-title" id="modalEditarProveedorLabel">
                        Editar proveedor
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Cerrar">
                    </button>

                </div>

                {{-- envia los cambios al controlador --}}
                <form method="post" action="{{ route('proveedores.procesar') }}">

                    @csrf

                    <input type="hidden" name="accion" value="actualizar">
                    <input type="hidden" name="id" value="{{ $proveedorEditar->id }}">

                    <div class="modal-body">

                        @include('proveedores.Pformulario', [
                            'prefijo' => 'editar',
                            'datos' => $proveedorEditar
                        ])

                    </div>

                    <div class="modal-footer">

                        <a href="{{ route('proveedores.index') }}"
                           class="btn btn-secondary">
                            Cancelar
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-floppy me-1"></i>
                            Guardar cambios
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>
@endif