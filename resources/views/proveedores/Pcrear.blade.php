{{-- modal de registro de proveedores --}}
<div class="modal fade"
     id="modalCrearProveedor"
     tabindex="-1"
     aria-labelledby="modalCrearProveedorLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="modalCrearProveedorLabel">
                    Registrar proveedor
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Cerrar"></button>
            </div>

            <form method="post" action="{{ route('proveedores.procesar') }}">
                @csrf

                <input type="hidden" name="accion" value="crear">

                <div class="modal-body">
                    @include('proveedores.Pformulario', [
                        'prefijo' => 'crear',
                        'datos' => null
                    ])
                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Cancelar
                    </button>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-floppy me-1"></i>
                        Guardar proveedor
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>