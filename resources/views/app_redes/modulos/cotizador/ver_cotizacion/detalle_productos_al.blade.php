<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox@3/dist/css/glightbox.min.css">

<style>
    .ficha-al-indice {
        background: #ffffff;
        max-width: 900px;
        margin: 20px auto 0 auto;
        padding: 14px 20px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.08);
        border-top: 3px solid #1a4189;
    }

    .ficha-al-indice-titulo {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #1a4189;
        margin: 0 0 10px 0;
    }

    .ficha-al-indice-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .ficha-al-indice-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 11px;
        background: #f4f7fc;
        border: 1px solid #d5e0f2;
        border-radius: 999px;
        color: #1a4189 !important;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none !important;
        transition: background-color 0.15s ease, border-color 0.15s ease;
        max-width: 100%;
    }

    .ficha-al-indice-chip:hover {
        background: #e6eefb;
        border-color: #1a4189;
    }

    .ficha-al-indice-sku {
        color: #1a4189;
        font-weight: 700;
        white-space: nowrap;
    }

    .ficha-al-indice-nombre {
        color: #374151;
        font-weight: 500;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 240px;
    }

    .ficha-al {
        background: #ffffff;
        border: none;
        position: relative;
        max-width: 900px;
        margin: 20px auto 0 auto;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        scroll-margin-top: 16px;
    }

    .ficha-al-inner {
        padding: 20px 20px 0 20px;
    }

    .ficha-al-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 10px;
    }

    .ficha-al-sku-badge {
        display: inline-block;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #1a4189;
        background: #eef4fc;
        border-left: 3px solid #f2bc1c;
        padding: 4px 10px;
        margin-bottom: 6px;
    }

    .ficha-al-titulo {
        margin: 0;
        font-size: 21px;
        line-height: 1.25;
        font-weight: 700;
        color: #1f2937;
    }

    .ficha-al-logo-box {
        text-align: right;
        flex-shrink: 0;
    }

    .ficha-al-logo-box img {
        width: 200px;
        max-width: 100%;
        height: auto;
    }

    .ficha-al-slogan {
        font-weight: bold;
        color: #666666;
        font-size: 12px;
        margin: 4px 0 0 0;
    }

    .ficha-al-cuerpo {
        margin-top: 18px;
    }

    .ficha-al-gallery-stage {
        max-width: 540px;
        margin: 0 auto;
    }

    /* Respaldo si el CDN de Swiper no carga */
    .ficha-al .swiper:not(.swiper-initialized) .swiper-slide:not(:first-child) {
        display: none;
    }

    .ficha-al .ficha-al-thumbs:not(.swiper-initialized) {
        display: none;
    }

    .ficha-al-main,
    .ficha-al-single-img {
        position: relative;
        width: 100%;
        aspect-ratio: 4 / 3;
        max-height: 380px;
        background: #f6f8fb;
        border: 1px solid #e5e9f2;
        border-radius: 8px;
        overflow: hidden;
    }

    .ficha-al-main .swiper-slide,
    .ficha-al-single-img {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .ficha-al-main .swiper-slide a,
    .ficha-al-single-img a {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        cursor: zoom-in;
    }

    .ficha-al-main img,
    .ficha-al-single-img img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    .ficha-al-zoom-hint {
        position: absolute;
        left: 10px;
        bottom: 10px;
        z-index: 4;
        background: rgba(26, 65, 137, 0.85);
        color: #ffffff;
        font-size: 11px;
        font-weight: 600;
        padding: 4px 8px;
        border-radius: 4px;
        pointer-events: none;
    }

    .ficha-al-main .swiper-button-prev,
    .ficha-al-main .swiper-button-next {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.92);
        color: #1a4189;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.16);
    }

    .ficha-al-main .swiper-button-prev:after,
    .ficha-al-main .swiper-button-next:after {
        font-size: 14px;
        font-weight: 700;
    }

    .ficha-al-main .swiper-pagination-fraction {
        left: auto;
        right: 10px;
        bottom: 10px;
        width: auto;
        padding: 3px 9px;
        border-radius: 999px;
        background: rgba(17, 24, 39, 0.72);
        color: #ffffff;
        font-size: 11px;
        font-weight: 600;
    }

    .ficha-al-thumbs {
        margin-top: 10px;
    }

    .ficha-al-thumbs .swiper-slide {
        height: 62px;
        border-radius: 6px;
        border: 2px solid #e5e9f2;
        background: #f6f8fb;
        overflow: hidden;
        cursor: pointer;
        opacity: 0.68;
        transition: opacity 0.15s ease, border-color 0.15s ease;
    }

    .ficha-al-thumbs .swiper-slide-thumb-active,
    .ficha-al-thumbs .swiper-slide:hover {
        opacity: 1;
        border-color: #1a4189;
    }

    .ficha-al-thumbs img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .ficha-al-subtitulo {
        border-bottom: 2px solid #f2bc1c;
        display: inline-block;
        padding-bottom: 4px;
        margin: 0 0 10px 0;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.04em;
        color: #1a4189;
        text-transform: uppercase;
    }

    .ficha-al-desc,
    .ficha-al-tab-panel {
        font-size: 14px;
        line-height: 1.58;
        color: #374151;
    }

    .ficha-al-desc > :first-child,
    .ficha-al-tab-panel > :first-child {
        margin-top: 0;
    }

    .ficha-al-desc p,
    .ficha-al-tab-panel p {
        font-size: 14px;
        line-height: 1.58;
        margin: 0 0 8px 0;
    }

    .ficha-al-desc h1,
    .ficha-al-desc h2,
    .ficha-al-tab-panel h1,
    .ficha-al-tab-panel h2 {
        font-size: 15.5px;
        font-weight: 700;
        line-height: 1.35;
        color: #1a4189;
        margin: 14px 0 6px 0;
    }

    .ficha-al-desc h3,
    .ficha-al-desc h4,
    .ficha-al-desc h5,
    .ficha-al-desc h6,
    .ficha-al-tab-panel h3,
    .ficha-al-tab-panel h4,
    .ficha-al-tab-panel h5,
    .ficha-al-tab-panel h6 {
        font-size: 14.5px;
        font-weight: 700;
        line-height: 1.35;
        color: #1f2937;
        margin: 12px 0 5px 0;
    }

    .ficha-al-desc ul,
    .ficha-al-desc ol,
    .ficha-al-tab-panel ul,
    .ficha-al-tab-panel ol {
        margin: 0 0 10px 0;
        padding-left: 20px;
    }

    .ficha-al-desc li,
    .ficha-al-tab-panel li {
        font-size: 14px;
        line-height: 1.55;
        margin-bottom: 3px;
    }

    .ficha-al-desc .ql-size-huge,
    .ficha-al-tab-panel .ql-size-huge {
        font-size: 16px !important;
    }

    .ficha-al-desc .ql-size-large,
    .ficha-al-tab-panel .ql-size-large {
        font-size: 15px !important;
    }

    .ficha-al-desc .ql-size-small,
    .ficha-al-tab-panel .ql-size-small {
        font-size: 12.5px !important;
    }

    .ficha-al-desc img {
        max-width: 100%;
        height: auto;
    }

    .ficha-al-volver {
        display: inline-block;
        margin-top: 12px;
        font-size: 12.5px;
        font-weight: 600;
        color: #1a4189 !important;
        text-decoration: none !important;
    }

    .ficha-al-volver:hover {
        text-decoration: underline !important;
    }

    .ficha-al-tabs-wrap {
        margin-top: 20px;
        border-top: 1px solid #e5e9f2;
        padding-top: 14px;
    }

    .ficha-al-volver-wrap {
        margin-top: 14px;
        text-align: right;
    }

    .ficha-al-tabs-nav {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e5e9f2;
        margin-bottom: 14px;
    }

    .ficha-al-tab-btn {
        background: transparent;
        border: none;
        border-bottom: 3px solid transparent;
        margin-bottom: -2px;
        padding: 8px 14px;
        font-size: 13px;
        font-weight: 700;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        cursor: pointer;
        transition: color 0.15s ease, border-color 0.15s ease;
    }

    .ficha-al-tab-btn:hover {
        color: #1a4189;
    }

    .ficha-al-tab-btn.is-active {
        color: #1a4189;
        border-bottom-color: #f2bc1c;
    }

    .ficha-al-tab-panel {
        display: none;
    }

    .ficha-al-tab-panel.is-active {
        display: block;
    }

    .ficha-al-tab-panel img {
        max-width: 100%;
        height: auto;
    }

    .ficha-al-tab-panel table {
        max-width: 100%;
    }

    /* Footer bancario compacto (Opción 3: franja de una línea a lo ancho) */
    .ficha-al-footer-wrap {
        margin-top: 24px;
        padding-top: 16px;
        padding-bottom: 78px;
        border-top: 1px solid #e5e9f2;
    }

    .ficha-al-bbva-strip {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px 16px;
        padding: 10px 14px;
        background: #f8fafd;
        border: 1px solid #d5e1f2;
        border-left: 4px solid #1a4189;
        border-radius: 7px;
        box-shadow: 0 2px 6px rgba(26, 65, 137, 0.04);
    }

    .ficha-al-bbva-brand {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
        flex-shrink: 0;
    }

    .ficha-al-bbva-logo {
        height: 15px;
        width: auto;
        display: block;
        object-fit: contain;
        flex-shrink: 0;
    }

    .ficha-al-bbva-sep {
        width: 1px;
        height: 18px;
        background: #cbd8eb;
        flex-shrink: 0;
    }

    .ficha-al-bbva-owner {
        font-size: 11.5px;
        font-weight: 700;
        color: #1a4189;
        letter-spacing: 0.02em;
        white-space: nowrap;
    }

    .ficha-al-bbva-datos {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
    }

    .ficha-al-bbva-item {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 4px 8px 4px 10px;
        background: #ffffff;
        border: 1px solid #e2eaf5;
        border-radius: 6px;
    }

    .ficha-al-bbva-lbl {
        font-size: 9.5px;
        font-weight: 700;
        letter-spacing: 0.07em;
        text-transform: uppercase;
        color: #64748b;
    }

    .ficha-al-bbva-num {
        font-size: 12.5px;
        font-weight: 700;
        color: #171921;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    .ficha-al-bbva-item .coti-copy-btn {
        padding: 2px 7px;
        font-size: 10.5px;
    }

    @media (max-width: 767px) {
        .ficha-al-head {
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .ficha-al-logo-box {
            text-align: center;
        }

        .ficha-al-titulo {
            font-size: 18px;
        }

        .ficha-al-gallery {
            margin-bottom: 16px;
        }

        .ficha-al-indice-nombre {
            max-width: 175px;
        }

        .ficha-al-bbva-strip {
            flex-direction: column;
            align-items: stretch;
            gap: 10px;
        }

        .ficha-al-bbva-brand {
            justify-content: center;
            padding-bottom: 8px;
            border-bottom: 1px solid #e2eaf5;
        }

        .ficha-al-bbva-owner {
            white-space: normal;
            font-size: 11px;
        }

        .ficha-al-bbva-datos {
            flex-direction: column;
            align-items: stretch;
            gap: 6px;
        }

        .ficha-al-bbva-item {
            justify-content: space-between;
            padding: 6px 10px;
        }
    }
</style>

@php
    $fichasRenderizables = [];
    if (!empty($idsproducts_unicos)) {
        foreach ($idsproducts_unicos as $idProdUnico) {
            $pid = (int) $idProdUnico;
            if (isset($productosFicha[$pid])) {
                $fichasRenderizables[] = $productosFicha[$pid];
            }
        }
    }
@endphp

@if (count($fichasRenderizables) > 1)
    <nav class="ficha-al-indice" aria-label="Índice de fichas técnicas">
        <p class="ficha-al-indice-titulo">
            <i class="fa fa-th-list" aria-hidden="true"></i> Fichas técnicas ({{ count($fichasRenderizables) }})
        </p>
        <div class="ficha-al-indice-chips">
            @foreach ($fichasRenderizables as $prodIdx)
                <a href="#{{ $prodIdx->SKU }}" class="ficha-al-indice-chip">
                    <span class="ficha-al-indice-sku">{{ $prodIdx->SKU }}</span>
                    <span>·</span>
                    <span class="ficha-al-indice-nombre">{{ $prodIdx->nombre_p }}</span>
                </a>
            @endforeach
        </div>
    </nav>
@endif

@foreach ($fichasRenderizables as $infoProducto)
    @php
        $pid = (int) $infoProducto->id_producto;
        $imagenesFicha = isset($galeriasFicha[$pid]) ? $galeriasFicha[$pid] : [];
        $numImagenes = count($imagenesFicha);

        $htmlDesc = \App\Utilidades::limpiarHtmlFicha($infoProducto->descripcion_producto);
        $htmlCarac = \App\Utilidades::limpiarHtmlFicha($infoProducto->caracteristicas_producto);
        $htmlExtra = \App\Utilidades::limpiarHtmlFicha($infoProducto->extra_info_producto);

        $tieneDesc = trim(strip_tags($htmlDesc, '<img><table><iframe>')) !== '';
        $tieneCarac = trim(strip_tags($htmlCarac, '<img><table><iframe>')) !== '';
        $tieneExtra = trim(strip_tags($htmlExtra, '<img><table><iframe>')) !== '';
        $descEsLarga = $tieneDesc && (strlen(trim(strip_tags($htmlDesc))) > 480 || preg_match('/<h[1-6]\b/i', $htmlDesc));

        $seccionesFicha = [];
        if ($descEsLarga) {
            $seccionesFicha[] = ['id' => 'desc-' . $pid, 'titulo' => 'Descripción', 'html' => $htmlDesc];
        }
        if ($tieneCarac) {
            $seccionesFicha[] = ['id' => 'carac-' . $pid, 'titulo' => 'Características', 'html' => $htmlCarac];
        }
        if ($tieneExtra) {
            $seccionesFicha[] = ['id' => 'extra-' . $pid, 'titulo' => 'Información adicional', 'html' => $htmlExtra];
        }
    @endphp

    <section id="{{ $infoProducto->SKU }}" class="ficha-al">
        <div class="ficha-al-inner">
            <div class="ficha-al-head">
                <div>
                    <span class="ficha-al-sku-badge">ANEXO ({{ $infoProducto->SKU }})</span>
                    <h3 class="ficha-al-titulo">{{ $infoProducto->nombre_p }}</h3>
                </div>
                <div class="ficha-al-logo-box">
                    <img src="{{ $ruta_logo }}" alt="Andamios Ligeros">
                    <p class="ficha-al-slogan">50% más ligero, misma resistencia.</p>
                </div>
            </div>

            <img src="{{ url('cotizaciones/img/Header-Cinta-de-Seguridad.png') }}" class="img-responsive" style="width: 100%;" alt="">

            @if (!$descEsLarga || $numImagenes > 0)
                <div class="{{ $descEsLarga ? 'ficha-al-cuerpo' : 'row ficha-al-cuerpo' }}">
                    @if ($numImagenes > 0)
                        <div class="{{ $descEsLarga ? 'ficha-al-gallery-stage' : 'col-md-6 col-xs-12' }}">
                            <div class="ficha-al-gallery" data-ficha-gallery="{{ $pid }}">
                                @if ($numImagenes > 1)
                                    <div class="swiper ficha-al-main">
                                        <div class="swiper-wrapper">
                                            @foreach ($imagenesFicha as $imgItem)
                                                <div class="swiper-slide">
                                                    <a class="glightbox" data-gallery="ficha-{{ $pid }}" href="{{ $imgItem['url'] }}" data-title="{{ $infoProducto->nombre_p }}">
                                                        <img src="{{ $imgItem['url'] }}" alt="{{ $imgItem['alt'] }}" loading="lazy">
                                                    </a>
                                                </div>
                                            @endforeach
                                        </div>
                                        <div class="swiper-button-prev" aria-label="Imagen anterior"></div>
                                        <div class="swiper-button-next" aria-label="Siguiente imagen"></div>
                                        <div class="swiper-pagination"></div>
                                        <span class="ficha-al-zoom-hint"><i class="fa fa-search-plus" aria-hidden="true"></i> Ampliar</span>
                                    </div>

                                    <div class="swiper ficha-al-thumbs">
                                        <div class="swiper-wrapper">
                                            @foreach ($imagenesFicha as $imgItem)
                                                <div class="swiper-slide">
                                                    <img src="{{ $imgItem['url'] }}" alt="{{ $imgItem['alt'] }}" loading="lazy">
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @else
                                    <div class="ficha-al-single-img">
                                        <a class="glightbox" data-gallery="ficha-{{ $pid }}" href="{{ $imagenesFicha[0]['url'] }}" data-title="{{ $infoProducto->nombre_p }}">
                                            <img src="{{ $imagenesFicha[0]['url'] }}" alt="{{ $imagenesFicha[0]['alt'] }}" loading="lazy">
                                        </a>
                                        <span class="ficha-al-zoom-hint"><i class="fa fa-search-plus" aria-hidden="true"></i> Ampliar</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if (!$descEsLarga)
                        <div class="{{ $numImagenes > 0 ? 'col-md-6' : 'col-md-12' }} col-xs-12">
                            <h5 class="ficha-al-subtitulo">Descripción</h5>
                            <div class="ficha-al-desc">
                                {!! $htmlDesc !!}
                            </div>

                            <a href="#" class="ficha-al-volver">↑ Volver al resumen de la cotización</a>
                        </div>
                    @endif
                </div>
            @endif

            @if (count($seccionesFicha) > 0)
                <div class="ficha-al-tabs-wrap">
                    @if (count($seccionesFicha) > 1)
                        <div class="ficha-al-tabs-nav" role="tablist">
                            @foreach ($seccionesFicha as $idxSec => $sec)
                                <button type="button"
                                    class="ficha-al-tab-btn {{ $idxSec === 0 ? 'is-active' : '' }}"
                                    data-tab-target="{{ $sec['id'] }}"
                                    role="tab"
                                    aria-selected="{{ $idxSec === 0 ? 'true' : 'false' }}">
                                    {{ $sec['titulo'] }}
                                </button>
                            @endforeach
                        </div>
                        @foreach ($seccionesFicha as $idxSec => $sec)
                            <div class="ficha-al-tab-panel {{ $idxSec === 0 ? 'is-active' : '' }}"
                                data-tab-panel="{{ $sec['id'] }}"
                                role="tabpanel">
                                {!! $sec['html'] !!}
                            </div>
                        @endforeach
                    @else
                        <h5 class="ficha-al-subtitulo">{{ $seccionesFicha[0]['titulo'] }}</h5>
                        <div class="ficha-al-tab-panel is-active">
                            {!! $seccionesFicha[0]['html'] !!}
                        </div>
                    @endif
                </div>
            @endif

            @if ($descEsLarga)
                <div class="ficha-al-volver-wrap">
                    <a href="#" class="ficha-al-volver">↑ Volver al resumen de la cotización</a>
                </div>
            @endif

            <div class="ficha-al-footer-wrap">
                <div class="ficha-al-bbva-strip">
                    <div class="ficha-al-bbva-brand">
                        <img src="{{ url('cotizaciones/img/logo-bbva.png') }}" alt="BBVA" class="ficha-al-bbva-logo">
                        <span class="ficha-al-bbva-sep" aria-hidden="true"></span>
                        <span class="ficha-al-bbva-owner">REDES ANTICAÍDAS S.A. DE C.V.</span>
                    </div>
                    <div class="ficha-al-bbva-datos">
                        <div class="ficha-al-bbva-item">
                            <span class="ficha-al-bbva-lbl">Cuenta</span>
                            <span class="ficha-al-bbva-num">012 059 1289</span>
                            <button type="button" class="coti-copy-btn" data-copy="0120591289" aria-label="Copiar número de cuenta">
                                <i class="fa fa-clone" aria-hidden="true"></i>
                                <span>Copiar</span>
                            </button>
                        </div>
                        <div class="ficha-al-bbva-item">
                            <span class="ficha-al-bbva-lbl">CLABE</span>
                            <span class="ficha-al-bbva-num">012910001205912892</span>
                            <button type="button" class="coti-copy-btn" data-copy="012910001205912892" aria-label="Copiar CLABE interbancaria">
                                <i class="fa fa-clone" aria-hidden="true"></i>
                                <span>Copiar</span>
                            </button>
                        </div>
                    </div>
                </div>
                <img class="footer-img" src="{{ url('cotizaciones/img/COTIZACION-Cinta-Seguridad-Hecho-En-Mexico.png') }}" alt="">
            </div>
        </div>
    </section>
@endforeach

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/glightbox@3/dist/js/glightbox.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof Swiper !== 'undefined') {
            var galerias = document.querySelectorAll('.ficha-al-gallery');
            galerias.forEach(function (galeria) {
                var mainEl = galeria.querySelector('.ficha-al-main');
                if (!mainEl) {
                    return;
                }
                var thumbsEl = galeria.querySelector('.ficha-al-thumbs');
                var thumbsSwiper = null;

                if (thumbsEl) {
                    thumbsSwiper = new Swiper(thumbsEl, {
                        spaceBetween: 8,
                        slidesPerView: 4,
                        freeMode: true,
                        watchSlidesProgress: true,
                        breakpoints: {
                            768: {
                                slidesPerView: 5
                            }
                        }
                    });
                }

                new Swiper(mainEl, {
                    spaceBetween: 10,
                    keyboard: {
                        enabled: true
                    },
                    navigation: {
                        nextEl: mainEl.querySelector('.swiper-button-next'),
                        prevEl: mainEl.querySelector('.swiper-button-prev')
                    },
                    pagination: {
                        el: mainEl.querySelector('.swiper-pagination'),
                        type: 'fraction'
                    },
                    thumbs: thumbsSwiper ? { swiper: thumbsSwiper } : undefined
                });
            });
        }

        if (typeof GLightbox !== 'undefined') {
            GLightbox({
                selector: '.ficha-al .glightbox'
            });
        }

        var seccionesFicha = document.querySelectorAll('.ficha-al');
        seccionesFicha.forEach(function (ficha) {
            var botones = ficha.querySelectorAll('[data-tab-target]');
            var paneles = ficha.querySelectorAll('[data-tab-panel]');
            if (!botones.length || !paneles.length) {
                return;
            }

            botones.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var target = btn.getAttribute('data-tab-target');
                    botones.forEach(function (b) {
                        var activo = b === btn;
                        b.classList.toggle('is-active', activo);
                        b.setAttribute('aria-selected', activo ? 'true' : 'false');
                    });
                    paneles.forEach(function (panel) {
                        panel.classList.toggle('is-active', panel.getAttribute('data-tab-panel') === target);
                    });
                });
            });
        });
    });
</script>
