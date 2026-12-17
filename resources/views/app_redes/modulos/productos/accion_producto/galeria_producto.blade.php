@if(isset($accion) && $accion == 'editar' && !empty($detalle_producto) && $detalle_producto->giro_producto == 'al')
<div class="col-md-12 mt-3 mb-3">
    <div class="card border-left-primary shadow-sm">
        <div class="card-header py-2 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Galería de imágenes (ficha técnica web)</h6>
        </div>
        <div class="card-body">
            <p class="small text-muted mb-2">
                La imagen principal siempre aparece primero y es la única que se usa en el PDF. Arrastra las miniaturas para reordenar.
            </p>

            @if((empty($galeria) || count($galeria) == 0) && !empty($conteoGaleriaTienda) && $conteoGaleriaTienda > 0)
                <div class="alert alert-info py-2 px-3 small mb-3">
                    <i class="fas fa-info-circle"></i>
                    Mientras no agregues imágenes, la cotización mostrará {{ $conteoGaleriaTienda }} {{ $conteoGaleriaTienda == 1 ? 'imagen' : 'imágenes' }} de la tienda en línea.
                </div>
            @endif

            <div class="form-row align-items-center mb-2">
                <div class="col-md-8 mb-2 mb-md-0">
                    <input type="file" id="galeria_input" class="form-control-file" multiple accept="image/jpeg,image/png,image/webp">
                    <small class="form-text text-muted">Formatos permitidos: JPG, PNG o WEBP (máximo 8 MB por imagen).</small>
                </div>
                <div class="col-md-4 text-md-right">
                    <button type="button" id="btn_subir_galeria" class="btn btn-sm btn-primary">
                        <i class="fas fa-upload"></i> Subir imágenes
                    </button>
                </div>
            </div>

            <div id="galeria_progreso" class="small text-primary font-weight-bold mb-2" style="display: none;"></div>

            <div id="galeria_lista" data-id-producto="{{ $detalle_producto->id_producto }}">
                @include('app_redes.modulos.productos.accion_producto.galeria_lista')
            </div>
        </div>
    </div>
</div>
@elseif(isset($accion) && $accion == 'agregar')
<div class="col-md-12 mt-3 mb-3">
    <div class="alert alert-light border small text-muted mb-0">
        <i class="fas fa-images"></i>
        Para productos de Andamios Ligeros podrás agregar la galería después de guardar, desde Editar.
    </div>
</div>
@endif
