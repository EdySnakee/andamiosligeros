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
<div class="col-md-12 mt-3 mb-3" id="bloque_galeria_agregar">
    <style>
        .galeria-prod-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 12px;
        }
        .galeria-item {
            position: relative;
            width: 130px;
            border: 1px solid #d1d3e2;
            border-radius: 6px;
            background: #f8f9fc;
            padding: 4px;
            cursor: grab;
        }
        .galeria-item:active {
            cursor: grabbing;
        }
        .galeria-item.sortable-ghost {
            opacity: 0.45;
        }
        .galeria-item img {
            width: 100%;
            height: 110px;
            object-fit: cover;
            border-radius: 4px;
            display: block;
        }
        .galeria-item .btn-quitar-galeria-inicial {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #ffffff;
            color: #e74a3b;
            border: none;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            line-height: 24px;
            text-align: center;
            padding: 0;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
            font-size: 16px;
        }
        .galeria-item .btn-quitar-galeria-inicial:hover {
            color: #be2617;
        }
        .galeria-item-orden {
            font-size: 11px;
            color: #858796;
            text-align: center;
            margin-top: 4px;
            user-select: none;
        }
    </style>
    <div class="card border-left-primary shadow-sm">
        <div class="card-header py-2 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Galería de imágenes (ficha técnica web)</h6>
        </div>
        <div class="card-body">
            <p class="small text-muted mb-2">
                Opcional. La imagen principal siempre aparece primero y es la única que se usa en el PDF. Arrastra las miniaturas para ordenarlas; se subirán al guardar el producto.
            </p>
            <div class="form-group mb-2">
                <input type="file" id="galeria_inicial_input" class="form-control-file" multiple accept="image/jpeg,image/png,image/webp">
                <small class="form-text text-muted">Formatos permitidos: JPG, PNG o WEBP (máximo 8 MB por imagen).</small>
            </div>
            <div id="galeria_inicial_preview" class="galeria-prod-grid"></div>
            <div id="galeria_inicial_vacia" class="text-muted small mt-1">
                Aún no has seleccionado imágenes adicionales para la galería.
            </div>
        </div>
    </div>
</div>
@endif
