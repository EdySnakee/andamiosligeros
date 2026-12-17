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
        transition: box-shadow 0.15s ease, transform 0.15s ease;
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
    .galeria-item .btn-eliminar-galeria {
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
    .galeria-item .btn-eliminar-galeria:hover {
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

@if(!empty($galeria) && count($galeria) > 0)
    <div class="galeria-prod-grid" id="galeria_sortable">
        @foreach($galeria as $index => $item)
            <div class="galeria-item" data-id="{{ $item->id_imagen }}">
                <img src="{{ url('storage/productos/' . $item->id_producto . '/galeria/' . $item->archivo) }}" alt="{{ $item->alt ?: 'Imagen de galería' }}">
                <button type="button" class="btn-eliminar-galeria" data-id="{{ $item->id_imagen }}" title="Eliminar imagen de la galería">
                    <i class="fas fa-times-circle"></i>
                </button>
                <div class="galeria-item-orden">
                    <i class="fas fa-grip-vertical"></i> #{{ $index + 1 }}
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="text-muted small mt-2" id="galeria_vacia_msg">
        Aún no hay imágenes en la galería propia de este producto.
    </div>
@endif
