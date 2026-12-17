@php
    $amzImagenes = [];
    $amzVistas = [];
    $amzTitulo = !empty($info_producto->post_titulo) ? trim($info_producto->post_titulo) : 'Producto';
    $amzAltBase = !empty($info_producto->imagen_alt) ? trim($info_producto->imagen_alt) : $amzTitulo;

    $amzAgregarImg = function ($url, $alt) use (&$amzImagenes, &$amzVistas, $amzAltBase) {
        $url = trim((string) $url);
        if ($url === '' || isset($amzVistas[$url])) {
            return;
        }
        $amzVistas[$url] = true;
        $amzImagenes[] = [
            'url' => $url,
            'alt' => trim((string) $alt) !== '' ? trim((string) $alt) : $amzAltBase,
        ];
    };

    if (!empty($info_producto->imagen_portada)) {
        $amzAgregarImg($info_producto->imagen_portada, $amzAltBase);
    }

    if (!empty($galeria_productos) && !$galeria_productos->isEmpty()) {
        foreach ($galeria_productos as $item_gal) {
            if (!empty($item_gal->file_url)) {
                $amzAgregarImg($item_gal->file_url, $item_gal->file_alt);
            }
        }
    }

    $amzTotal = count($amzImagenes);
    $amzThumbsMax = 7;
    $amzTieneMas = ($amzTotal > $amzThumbsMax);
    $amzRestantes = $amzTieneMas ? ($amzTotal - 6) : 0;
@endphp

<style>
    .amz-gal-wrap {
        position: relative;
        width: 100%;
        user-select: none;
    }

    @media (min-width: 992px) {
        .amz-gal-wrap {
            position: sticky;
            top: var(--amz-sticky-top, 144px);
            z-index: 25;
        }
        .amz-gal-wrap.is-zooming {
            z-index: 90;
        }
    }

    /* Vista escritorio */
    .amz-gal-desktop {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        position: relative;
    }

    .amz-gal-thumbs {
        display: flex;
        flex-direction: column;
        gap: 8px;
        width: 68px;
        flex-shrink: 0;
    }

    .amz-gal-thumb {
        position: relative;
        width: 64px;
        height: 64px;
        padding: 3px;
        border: 1.5px solid #d5d9d9;
        border-radius: 6px;
        background: #ffffff;
        cursor: pointer;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: border-color 0.14s ease, box-shadow 0.14s ease;
    }

    .amz-gal-thumb:hover,
    .amz-gal-thumb:focus {
        outline: none;
        border-color: #1a4189;
        box-shadow: 0 0 0 2px rgba(26, 65, 137, 0.16);
    }

    .amz-gal-thumb.is-active {
        border-color: #1a4189;
        border-width: 2px;
        box-shadow: 0 0 0 2px rgba(26, 65, 137, 0.22);
    }

    .amz-gal-thumb img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    .amz-gal-thumb-more-overlay {
        position: absolute;
        inset: 0;
        background: rgba(15, 23, 42, 0.62);
        color: #ffffff;
        font-size: 14px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        letter-spacing: 0.02em;
    }

    .amz-gal-stage-col {
        flex: 1;
        min-width: 0;
        position: relative;
    }

    .amz-gal-stage {
        position: relative;
        width: 100%;
        aspect-ratio: 1 / 1;
        max-height: 480px;
        border: 1px solid #e7ebf0;
        border-radius: 8px;
        background: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        cursor: pointer;
    }

    .amz-gal-stage img {
        max-width: 100%;
        max-height: 100%;
        width: auto;
        height: auto;
        object-fit: contain;
        display: block;
        pointer-events: none;
    }

    .amz-gal-lens {
        position: absolute;
        display: none;
        background: rgba(26, 65, 137, 0.16);
        border: 1px solid rgba(26, 65, 137, 0.48);
        pointer-events: none;
        z-index: 4;
    }

    .amz-gal-flyout {
        display: none;
        position: absolute;
        top: 0;
        left: calc(100% + 14px);
        background-color: #ffffff;
        background-repeat: no-repeat;
        border: 1px solid #d5d9d9;
        border-radius: 8px;
        box-shadow: 0 12px 32px rgba(15, 23, 42, 0.22);
        pointer-events: none;
        z-index: 95;
    }

    .amz-gal-expand-btn {
        position: absolute;
        right: 10px;
        bottom: 10px;
        z-index: 5;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        border: 1px solid #d5d9d9;
        background: rgba(255, 255, 255, 0.94);
        color: #1f2937;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .amz-gal-expand-btn:hover {
        background: #1a4189;
        color: #ffffff;
        border-color: #1a4189;
    }

    .amz-gal-hint {
        margin: 8px 0 0 0;
        text-align: center;
        font-size: 12px;
        color: #565959;
        line-height: 1.4;
    }

    /* Vista móvil */
    .amz-gal-mobile {
        display: none;
        position: relative;
    }

    .amz-gal-mob-track {
        display: flex;
        overflow-x: auto;
        scroll-snap-type: x mandatory;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
        border: 1px solid #e7ebf0;
        border-radius: 8px;
        background: #ffffff;
    }

    .amz-gal-mob-track::-webkit-scrollbar {
        display: none;
    }

    .amz-gal-mob-slide {
        flex: 0 0 100%;
        width: 100%;
        aspect-ratio: 1 / 1;
        scroll-snap-align: start;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 8px;
        cursor: pointer;
    }

    .amz-gal-mob-slide img {
        max-width: 100%;
        max-height: 100%;
        width: auto;
        height: auto;
        object-fit: contain;
        display: block;
    }

    .amz-gal-mob-counter {
        position: absolute;
        top: 10px;
        right: 10px;
        z-index: 3;
        background: rgba(15, 23, 42, 0.72);
        color: #ffffff;
        font-size: 11px;
        font-weight: 600;
        padding: 3px 9px;
        border-radius: 999px;
        pointer-events: none;
    }

    .amz-gal-mob-dots {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 10px;
    }

    .amz-gal-mob-dot {
        width: 8px;
        height: 8px;
        padding: 0;
        border-radius: 50%;
        border: 1px solid #9ca3af;
        background: #ffffff;
        cursor: pointer;
        transition: background-color 0.15s ease, transform 0.15s ease;
    }

    .amz-gal-mob-dot.is-active {
        background: #1a4189;
        border-color: #1a4189;
        transform: scale(1.18);
    }

    @media (max-width: 767px) {
        .amz-gal-desktop {
            display: none;
        }
        .amz-gal-mobile {
            display: block;
        }
    }

    /* Modal estilo Amazon */
    .amz-gal-modal {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 99999;
        background: rgba(15, 23, 42, 0.76);
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .amz-gal-modal.is-open {
        display: flex;
    }

    .amz-gal-modal-dialog {
        width: 100%;
        max-width: 1120px;
        height: min(88vh, 720px);
        background: #ffffff;
        border-radius: 10px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.35);
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    .amz-gal-modal-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 18px;
        border-bottom: 1px solid #e5e7eb;
        background: #f8fafc;
        height: 48px;
        flex-shrink: 0;
    }

    .amz-gal-modal-tab {
        font-size: 13px;
        font-weight: 700;
        color: #1a4189;
        height: 48px;
        display: inline-flex;
        align-items: center;
        border-bottom: 3px solid #f2bc1c;
        padding: 0 4px;
    }

    .amz-gal-modal-close {
        width: 34px;
        height: 34px;
        border-radius: 6px;
        border: 1px solid transparent;
        background: transparent;
        color: #374151;
        font-size: 24px;
        line-height: 1;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .amz-gal-modal-close:hover {
        background: #e5e7eb;
        color: #111827;
    }

    .amz-gal-modal-body {
        flex: 1;
        min-height: 0;
        display: flex;
    }

    .amz-gal-modal-viewer {
        flex: 1;
        min-width: 0;
        position: relative;
        background: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        padding: 18px;
    }

    .amz-gal-modal-img-wrap {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        cursor: zoom-in;
    }

    .amz-gal-modal-img-wrap.is-zoomed {
        cursor: zoom-out;
    }

    .amz-gal-modal-img {
        max-width: 100%;
        max-height: 100%;
        width: auto;
        height: auto;
        object-fit: contain;
        display: block;
        transition: transform 0.15s ease-out;
        transform-origin: center center;
        user-select: none;
    }

    .amz-gal-modal-img-wrap.is-zoomed .amz-gal-modal-img {
        transform: scale(2);
    }

    .amz-gal-modal-arrow {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        z-index: 4;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: 1px solid #d5d9d9;
        background: rgba(255, 255, 255, 0.94);
        color: #1f2937;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.14);
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .amz-gal-modal-arrow:hover {
        background: #1a4189;
        color: #ffffff;
        border-color: #1a4189;
    }

    .amz-gal-modal-prev { left: 14px; }
    .amz-gal-modal-next { right: 14px; }

    .amz-gal-modal-zoom-tip {
        position: absolute;
        bottom: 12px;
        left: 50%;
        transform: translateX(-50%);
        background: rgba(15, 23, 42, 0.72);
        color: #ffffff;
        font-size: 11px;
        padding: 4px 10px;
        border-radius: 999px;
        pointer-events: none;
    }

    .amz-gal-modal-side {
        width: 280px;
        flex-shrink: 0;
        border-left: 1px solid #e5e7eb;
        padding: 16px;
        display: flex;
        flex-direction: column;
        background: #ffffff;
        min-height: 0;
    }

    .amz-gal-modal-title {
        font-size: 14px;
        font-weight: 700;
        color: #111827;
        line-height: 1.35;
        margin: 0 0 6px 0;
    }

    .amz-gal-modal-counter {
        font-size: 12px;
        color: #6b7280;
        margin: 0 0 12px 0;
    }

    .amz-gal-modal-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 8px;
        overflow-y: auto;
        padding: 2px;
        align-content: start;
    }

    .amz-gal-modal-thumb {
        aspect-ratio: 1 / 1;
        padding: 3px;
        border: 1.5px solid #d5d9d9;
        border-radius: 6px;
        background: #ffffff;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .amz-gal-modal-thumb.is-active {
        border-color: #1a4189;
        border-width: 2px;
        box-shadow: 0 0 0 2px rgba(26, 65, 137, 0.2);
    }

    .amz-gal-modal-thumb img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    @media (max-width: 767px) {
        .amz-gal-modal {
            padding: 0;
        }
        .amz-gal-modal-dialog {
            height: 100vh;
            max-width: 100%;
            border-radius: 0;
        }
        .amz-gal-modal-body {
            flex-direction: column;
        }
        .amz-gal-modal-viewer {
            padding: 12px;
        }
        .amz-gal-modal-side {
            width: 100%;
            border-left: none;
            border-top: 1px solid #e5e7eb;
            padding: 10px 12px;
            flex-shrink: 0;
        }
        .amz-gal-modal-title,
        .amz-gal-modal-zoom-tip {
            display: none;
        }
        .amz-gal-modal-counter {
            margin-bottom: 8px;
        }
        .amz-gal-modal-grid {
            display: flex;
            flex-direction: row;
            overflow-x: auto;
            overflow-y: hidden;
            gap: 8px;
        }
        .amz-gal-modal-thumb {
            width: 58px;
            height: 58px;
            flex-shrink: 0;
        }
    }
</style>

@if ($amzTotal > 0)
<div class="amz-gal-wrap" id="amzGaleriaProducto" data-total="{{ $amzTotal }}">
    {{-- Escritorio --}}
    <div class="amz-gal-desktop">
        @if ($amzTotal > 1)
            <div class="amz-gal-thumbs" role="list" aria-label="Miniaturas del producto">
                @foreach ($amzImagenes as $idx => $img)
                    @if ($amzTieneMas && $idx == 6)
                        <button type="button"
                            class="amz-gal-thumb amz-gal-thumb-more"
                            data-open-modal-index="{{ $idx }}"
                            aria-label="Ver {{ $amzRestantes }} imágenes más">
                            <img src="{{ $img['url'] }}" alt="{{ $img['alt'] }}">
                            <span class="amz-gal-thumb-more-overlay">+{{ $amzRestantes }}</span>
                        </button>
                        @break
                    @else
                        <button type="button"
                            class="amz-gal-thumb {{ $idx === 0 ? 'is-active' : '' }}"
                            data-index="{{ $idx }}"
                            aria-label="Ver imagen {{ $idx + 1 }} de {{ $amzTotal }}">
                            <img src="{{ $img['url'] }}" alt="{{ $img['alt'] }}">
                        </button>
                    @endif
                @endforeach
            </div>
        @endif

        <div class="amz-gal-stage-col">
            <div class="amz-gal-stage" id="amzGalStage">
                <img id="amzGalMainImg" src="{{ $amzImagenes[0]['url'] }}" alt="{{ $amzImagenes[0]['alt'] }}">
                <div class="amz-gal-lens" id="amzGalLens"></div>
                <button type="button" class="amz-gal-expand-btn" id="amzGalExpandBtn" aria-label="Ver imagen ampliada">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="15 3 21 3 21 9"></polyline>
                        <polyline points="9 21 3 21 3 15"></polyline>
                        <line x1="21" y1="3" x2="14" y2="10"></line>
                        <line x1="3" y1="21" x2="10" y2="14"></line>
                    </svg>
                </button>
            </div>
            <div class="amz-gal-flyout" id="amzGalFlyout" aria-hidden="true"></div>
            <p class="amz-gal-hint" id="amzGalHint">
                Pasa el cursor sobre la imagen para hacer zoom · Haz clic para ver la imagen ampliada
            </p>
        </div>
    </div>

    {{-- Móvil --}}
    <div class="amz-gal-mobile">
        @if ($amzTotal > 1)
            <span class="amz-gal-mob-counter" id="amzGalMobCounter">1 / {{ $amzTotal }}</span>
        @endif
        <div class="amz-gal-mob-track" id="amzGalMobTrack">
            @foreach ($amzImagenes as $idx => $img)
                <div class="amz-gal-mob-slide" data-index="{{ $idx }}">
                    <img src="{{ $img['url'] }}" alt="{{ $img['alt'] }}" {{ $idx > 0 ? 'loading=lazy' : '' }}>
                </div>
            @endforeach
        </div>
        @if ($amzTotal > 1)
            <div class="amz-gal-mob-dots" id="amzGalMobDots">
                @foreach ($amzImagenes as $idx => $img)
                    <button type="button"
                        class="amz-gal-mob-dot {{ $idx === 0 ? 'is-active' : '' }}"
                        data-index="{{ $idx }}"
                        aria-label="Ir a la imagen {{ $idx + 1 }}"></button>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Modal estilo Amazon --}}
    <div class="amz-gal-modal" id="amzGalModal" role="dialog" aria-modal="true" aria-label="Galería de imágenes de {{ $amzTitulo }}">
        <div class="amz-gal-modal-dialog">
            <div class="amz-gal-modal-head">
                <span class="amz-gal-modal-tab">Imágenes ({{ $amzTotal }})</span>
                <button type="button" class="amz-gal-modal-close" id="amzGalModalClose" aria-label="Cerrar galería">&times;</button>
            </div>
            <div class="amz-gal-modal-body">
                <div class="amz-gal-modal-viewer" id="amzGalModalViewer">
                    @if ($amzTotal > 1)
                        <button type="button" class="amz-gal-modal-arrow amz-gal-modal-prev" id="amzGalModalPrev" aria-label="Imagen anterior">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="15 18 9 12 15 6"></polyline>
                            </svg>
                        </button>
                    @endif
                    <div class="amz-gal-modal-img-wrap" id="amzGalModalImgWrap">
                        <img class="amz-gal-modal-img" id="amzGalModalImg" src="{{ $amzImagenes[0]['url'] }}" alt="{{ $amzImagenes[0]['alt'] }}">
                    </div>
                    @if ($amzTotal > 1)
                        <button type="button" class="amz-gal-modal-arrow amz-gal-modal-next" id="amzGalModalNext" aria-label="Siguiente imagen">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="9 18 15 12 9 6"></polyline>
                            </svg>
                        </button>
                    @endif
                    <span class="amz-gal-modal-zoom-tip">Haz clic en la imagen para activar o quitar el zoom</span>
                </div>
                <div class="amz-gal-modal-side">
                    <h4 class="amz-gal-modal-title">{{ $amzTitulo }}</h4>
                    <p class="amz-gal-modal-counter" id="amzGalModalCounter">Imagen 1 de {{ $amzTotal }}</p>
                    <div class="amz-gal-modal-grid" id="amzGalModalGrid">
                        @foreach ($amzImagenes as $idx => $img)
                            <button type="button"
                                class="amz-gal-modal-thumb {{ $idx === 0 ? 'is-active' : '' }}"
                                data-index="{{ $idx }}"
                                aria-label="Seleccionar imagen {{ $idx + 1 }}">
                                <img src="{{ $img['url'] }}" alt="{{ $img['alt'] }}" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    var imagenes = {!! json_encode($amzImagenes, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!};
    if (!imagenes || !imagenes.length) {
        return;
    }

    var wrap = document.getElementById('amzGaleriaProducto');
    var stage = document.getElementById('amzGalStage');
    var mainImg = document.getElementById('amzGalMainImg');
    var lens = document.getElementById('amzGalLens');
    var flyout = document.getElementById('amzGalFlyout');
    var hintEl = document.getElementById('amzGalHint');
    var expandBtn = document.getElementById('amzGalExpandBtn');

    var desktopThumbs = wrap.querySelectorAll('.amz-gal-thumb[data-index]');
    var moreBtn = wrap.querySelector('.amz-gal-thumb-more');

    var mobTrack = document.getElementById('amzGalMobTrack');
    var mobCounter = document.getElementById('amzGalMobCounter');
    var mobDots = wrap.querySelectorAll('.amz-gal-mob-dot');

    var modal = document.getElementById('amzGalModal');
    var modalClose = document.getElementById('amzGalModalClose');
    var modalViewer = document.getElementById('amzGalModalViewer');
    var modalImgWrap = document.getElementById('amzGalModalImgWrap');
    var modalImg = document.getElementById('amzGalModalImg');
    var modalPrev = document.getElementById('amzGalModalPrev');
    var modalNext = document.getElementById('amzGalModalNext');
    var modalCounter = document.getElementById('amzGalModalCounter');
    var modalThumbs = modal.querySelectorAll('.amz-gal-modal-thumb');

    if (modal && modal.parentNode !== document.body) {
        document.body.appendChild(modal);
    }

    var activeIndex = 0;
    var modalIndex = 0;
    var modalZoomed = false;
    var zoomFactor = 2.4;
    var prevBodyOverflow = '';

    // Precarga ligera para cambios instantáneos en hover
    imagenes.forEach(function (item, idx) {
        if (idx > 0 && idx < 8) {
            var pre = new Image();
            pre.src = item.url;
        }
    });

    function clamp(val, min, max) {
        return Math.max(min, Math.min(max, val));
    }

    function selectDesktopImage(idx) {
        if (idx < 0 || idx >= imagenes.length) {
            return;
        }
        activeIndex = idx;
        mainImg.src = imagenes[idx].url;
        mainImg.alt = imagenes[idx].alt;

        desktopThumbs.forEach(function (btn) {
            btn.classList.toggle('is-active', parseInt(btn.getAttribute('data-index'), 10) === idx);
        });

        if (flyout.style.display === 'block') {
            flyout.style.backgroundImage = 'url("' + imagenes[idx].url.replace(/"/g, '\\"') + '")';
        }
    }

    desktopThumbs.forEach(function (btn) {
        var idx = parseInt(btn.getAttribute('data-index'), 10);
        btn.addEventListener('mouseenter', function () { selectDesktopImage(idx); });
        btn.addEventListener('focus', function () { selectDesktopImage(idx); });
        btn.addEventListener('click', function () { selectDesktopImage(idx); });
    });

    if (moreBtn) {
        moreBtn.addEventListener('click', function () {
            var startIdx = parseInt(moreBtn.getAttribute('data-open-modal-index'), 10) || 0;
            openModal(startIdx);
        });
    }

    // Cálculo del zoom flyout estilo Amazon
    function puedeUsarFlyout() {
        if (!window.matchMedia || !window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
            return { ok: false, espacio: 0 };
        }
        var rect = stage.getBoundingClientRect();
        var espacioDer = window.innerWidth - rect.right - 18;
        return { ok: espacioDer >= 280, espacio: espacioDer, rect: rect };
    }

    function actualizarStickyTop() {
        var navbar = document.getElementById('navbar');
        if (!navbar) {
            return;
        }
        var h = navbar.getBoundingClientRect().height;
        if (h > 0) {
            wrap.style.setProperty('--amz-sticky-top', Math.ceil(h + 16) + 'px');
        }
    }

    function actualizarHint() {
        if (!hintEl) {
            return;
        }
        var res = puedeUsarFlyout();
        hintEl.textContent = res.ok
            ? 'Pasa el cursor sobre la imagen para hacer zoom · Haz clic para ver la imagen ampliada'
            : 'Haz clic para ver la imagen ampliada';
    }
    actualizarStickyTop();
    actualizarHint();
    window.addEventListener('load', actualizarStickyTop);
    window.addEventListener('resize', function () {
        actualizarStickyTop();
        actualizarHint();
    });

    function ocultarZoom() {
        lens.style.display = 'none';
        flyout.style.display = 'none';
        wrap.classList.remove('is-zooming');
    }

    function moverZoom(e) {
        var check = puedeUsarFlyout();
        if (!check.ok || !mainImg.naturalWidth || !mainImg.naturalHeight) {
            ocultarZoom();
            return;
        }

        var rect = check.rect;
        var relX = e.clientX - rect.left;
        var relY = e.clientY - rect.top;

        var boxW = rect.width;
        var boxH = rect.height;
        var natW = mainImg.naturalWidth;
        var natH = mainImg.naturalHeight;
        var ratio = Math.min(boxW / natW, boxH / natH);
        var renderW = natW * ratio;
        var renderH = natH * ratio;
        var offsetX = (boxW - renderW) / 2;
        var offsetY = (boxH - renderH) / 2;

        if (relX < offsetX || relX > offsetX + renderW || relY < offsetY || relY > offsetY + renderH) {
            ocultarZoom();
            return;
        }

        var flyW = Math.min(500, Math.floor(check.espacio - 24));
        var flyH = Math.round(rect.height);
        var bgW = renderW * zoomFactor;
        var bgH = renderH * zoomFactor;

        var lensW = Math.min(renderW, flyW / zoomFactor);
        var lensH = Math.min(renderH, flyH / zoomFactor);

        var lensLeft = clamp(relX - lensW / 2, offsetX, offsetX + renderW - lensW);
        var lensTop = clamp(relY - lensH / 2, offsetY, offsetY + renderH - lensH);

        lens.style.width = lensW + 'px';
        lens.style.height = lensH + 'px';
        lens.style.left = lensLeft + 'px';
        lens.style.top = lensTop + 'px';
        lens.style.display = 'block';

        var posX = -(lensLeft - offsetX) * zoomFactor;
        var posY = -(lensTop - offsetY) * zoomFactor;
        if (bgW < flyW) {
            posX = (flyW - bgW) / 2;
        }
        if (bgH < flyH) {
            posY = (flyH - bgH) / 2;
        }

        flyout.style.width = flyW + 'px';
        flyout.style.height = flyH + 'px';
        flyout.style.backgroundImage = 'url("' + imagenes[activeIndex].url.replace(/"/g, '\\"') + '")';
        flyout.style.backgroundSize = bgW + 'px ' + bgH + 'px';
        flyout.style.backgroundPosition = posX + 'px ' + posY + 'px';
        flyout.style.display = 'block';
        wrap.classList.add('is-zooming');
    }

    stage.addEventListener('mousemove', moverZoom);
    stage.addEventListener('mouseleave', ocultarZoom);

    stage.addEventListener('click', function () {
        ocultarZoom();
        openModal(activeIndex);
    });

    if (expandBtn) {
        expandBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            ocultarZoom();
            openModal(activeIndex);
        });
    }

    // Carrusel móvil
    if (mobTrack) {
        var scrollTick = null;
        mobTrack.addEventListener('scroll', function () {
            if (scrollTick) {
                window.cancelAnimationFrame(scrollTick);
            }
            scrollTick = window.requestAnimationFrame(function () {
                var w = mobTrack.clientWidth || 1;
                var idx = clamp(Math.round(mobTrack.scrollLeft / w), 0, imagenes.length - 1);
                if (mobCounter) {
                    mobCounter.textContent = (idx + 1) + ' / ' + imagenes.length;
                }
                mobDots.forEach(function (dot) {
                    dot.classList.toggle('is-active', parseInt(dot.getAttribute('data-index'), 10) === idx);
                });
            });
        }, { passive: true });

        mobDots.forEach(function (dot) {
            dot.addEventListener('click', function () {
                var idx = parseInt(dot.getAttribute('data-index'), 10);
                mobTrack.scrollTo({
                    left: idx * mobTrack.clientWidth,
                    behavior: 'smooth'
                });
            });
        });

        var mobSlides = mobTrack.querySelectorAll('.amz-gal-mob-slide');
        mobSlides.forEach(function (slide) {
            slide.addEventListener('click', function () {
                var idx = parseInt(slide.getAttribute('data-index'), 10) || 0;
                openModal(idx);
            });
        });
    }

    // Modal ampliado
    function resetModalZoom() {
        modalZoomed = false;
        modalImgWrap.classList.remove('is-zoomed');
        modalImg.style.transformOrigin = 'center center';
    }

    function renderModalImage(idx) {
        modalIndex = ((idx % imagenes.length) + imagenes.length) % imagenes.length;
        resetModalZoom();
        modalImg.src = imagenes[modalIndex].url;
        modalImg.alt = imagenes[modalIndex].alt;
        if (modalCounter) {
            modalCounter.textContent = 'Imagen ' + (modalIndex + 1) + ' de ' + imagenes.length;
        }
        modalThumbs.forEach(function (btn) {
            var active = parseInt(btn.getAttribute('data-index'), 10) === modalIndex;
            btn.classList.toggle('is-active', active);
            if (active && typeof btn.scrollIntoView === 'function') {
                btn.scrollIntoView({ block: 'nearest', inline: 'nearest' });
            }
        });
    }

    function openModal(idx) {
        prevBodyOverflow = document.body.style.overflow;
        document.body.style.overflow = 'hidden';
        modal.classList.add('is-open');
        renderModalImage(idx);
    }

    function closeModal() {
        modal.classList.remove('is-open');
        document.body.style.overflow = prevBodyOverflow;
        resetModalZoom();
    }

    modalClose.addEventListener('click', closeModal);
    modal.addEventListener('click', function (e) {
        if (e.target === modal) {
            closeModal();
        }
    });

    if (modalPrev) {
        modalPrev.addEventListener('click', function (e) {
            e.stopPropagation();
            renderModalImage(modalIndex - 1);
        });
    }
    if (modalNext) {
        modalNext.addEventListener('click', function (e) {
            e.stopPropagation();
            renderModalImage(modalIndex + 1);
        });
    }

    modalThumbs.forEach(function (btn) {
        btn.addEventListener('click', function () {
            renderModalImage(parseInt(btn.getAttribute('data-index'), 10));
        });
    });

    modalImgWrap.addEventListener('click', function (e) {
        if (window.innerWidth < 768) {
            return;
        }
        modalZoomed = !modalZoomed;
        modalImgWrap.classList.toggle('is-zoomed', modalZoomed);
        if (modalZoomed) {
            var r = modalImgWrap.getBoundingClientRect();
            var px = clamp(((e.clientX - r.left) / r.width) * 100, 0, 100);
            var py = clamp(((e.clientY - r.top) / r.height) * 100, 0, 100);
            modalImg.style.transformOrigin = px + '% ' + py + '%';
        } else {
            modalImg.style.transformOrigin = 'center center';
        }
    });

    modalImgWrap.addEventListener('mousemove', function (e) {
        if (!modalZoomed || window.innerWidth < 768) {
            return;
        }
        var r = modalImgWrap.getBoundingClientRect();
        var px = clamp(((e.clientX - r.left) / r.width) * 100, 0, 100);
        var py = clamp(((e.clientY - r.top) / r.height) * 100, 0, 100);
        modalImg.style.transformOrigin = px + '% ' + py + '%';
    });

    // Swipe táctil dentro del modal
    var touchStartX = 0;
    var touchStartY = 0;
    modalViewer.addEventListener('touchstart', function (e) {
        if (e.touches && e.touches.length === 1) {
            touchStartX = e.touches[0].clientX;
            touchStartY = e.touches[0].clientY;
        }
    }, { passive: true });
    modalViewer.addEventListener('touchend', function (e) {
        if (imagenes.length <= 1 || !e.changedTouches || !e.changedTouches.length) {
            return;
        }
        var dx = e.changedTouches[0].clientX - touchStartX;
        var dy = e.changedTouches[0].clientY - touchStartY;
        if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy)) {
            renderModalImage(dx < 0 ? modalIndex + 1 : modalIndex - 1);
        }
    }, { passive: true });

    document.addEventListener('keydown', function (e) {
        if (!modal.classList.contains('is-open')) {
            return;
        }
        if (e.key === 'Escape') {
            closeModal();
        } else if (e.key === 'ArrowLeft' && imagenes.length > 1) {
            renderModalImage(modalIndex - 1);
        } else if (e.key === 'ArrowRight' && imagenes.length > 1) {
            renderModalImage(modalIndex + 1);
        }
    });
})();
</script>
@endif
