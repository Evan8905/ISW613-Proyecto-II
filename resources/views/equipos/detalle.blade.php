
{{-- Modal de detalle del equipo --}}
<div class="modal fade"
     id="modalDetalleEquipo"
     tabindex="-1"
     aria-labelledby="modalDetalleEquipoLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">

        <div class="modal-content">

            {{-- Encabezado --}}
            <div class="modal-header">

                <h5 class="modal-title" id="modalDetalleEquipoLabel">
                    Detalle del equipo
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Cerrar">
                </button>

            </div>

            {{-- Contenido --}}
            <div class="modal-body">

                <div class="row g-4">

                    {{-- Carrusel de imágenes del equipo --}}
                    <div class="col-md-6">

                        <div id="detalle_sin_imagenes"
                            class="border rounded bg-light d-flex flex-column
                                    align-items-center justify-content-center p-5">

                            <i class="bi bi-image display-1 text-secondary"></i>

                            <span class="text-muted mt-2">
                                No hay imágenes registradas.
                            </span>

                        </div>

                        <div id="carruselDetalleEquipo"
                            class="carousel carousel-dark slide border rounded d-none">

                            {{-- Contenedor dinámico de imágenes --}}
                            <div id="detalle_carrusel_imagenes"
                                class="carousel-inner">
                            </div>

                            {{-- Botón anterior --}}
                            <button class="carousel-control-prev"
                                    type="button"
                                    data-bs-target="#carruselDetalleEquipo"
                                    data-bs-slide="prev">

                                <span class="carousel-control-prev-icon"></span>
                                <span class="visually-hidden">Anterior</span>

                            </button>

                            {{-- Botón siguiente --}}
                            <button class="carousel-control-next"
                                    type="button"
                                    data-bs-target="#carruselDetalleEquipo"
                                    data-bs-slide="next">

                                <span class="carousel-control-next-icon"></span>
                                <span class="visually-hidden">Siguiente</span>

                            </button>

                        </div>

                    </div>

                    {{-- Información del equipo --}}
                    <div class="col-md-6">

                        <dl class="mb-0">

                            <dt>Código del equipo</dt>
                            <dd id="detalle_codigo" class="mb-3"></dd>

                            <dt>Nombre del equipo</dt>
                            <dd id="detalle_nombre" class="mb-3"></dd>

                            <dt>Categoría</dt>
                            <dd id="detalle_categoria" class="mb-3"></dd>

                            <dt>Estado</dt>
                            <dd id="detalle_estado" class="mb-3"></dd>

                        </dl>

                    </div>

                </div>

                <hr>

            </div>

            {{-- Botones --}}
            <div class="modal-footer">

                <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                    Cerrar
                </button>

            </div>

        </div>

    </div>

</div>
