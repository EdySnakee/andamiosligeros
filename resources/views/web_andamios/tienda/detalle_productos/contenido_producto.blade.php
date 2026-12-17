<style>
    /* =====================================================================
       REDISEÑO DETALLE DE PRODUCTO (TIENDA EN LÍNEA) - PREFIJO .prod-v2
       ===================================================================== */
    .cont-princ-product.prod-v2 {
        font-family: 'Poppins', sans-serif;
        color: #1f2937;
        padding: 26px 32px 38px 32px;
        border-radius: 14px;
    }

    .prod-v2-breadcrumb {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        color: #6b7280;
        margin: 0 0 14px 0;
    }

    .prod-v2-breadcrumb a {
        color: #6b7280;
        text-decoration: none;
        transition: color 0.15s ease;
    }

    .prod-v2-breadcrumb a:hover {
        color: #1a4189;
        text-decoration: underline;
    }

    .prod-v2-breadcrumb-sep {
        color: #9ca3af;
    }

    .prod-v2-breadcrumb-current {
        color: #374151;
        font-weight: 500;
    }

    .cont-princ-product.prod-v2 h1.prod-v2-title {
        font-family: 'Poppins', sans-serif;
        font-size: 26px;
        font-weight: 700;
        line-height: 1.28;
        color: #111827;
        margin: 0 0 22px 0;
    }

    .prod-v2-info {
        display: flex;
        flex-direction: column;
    }

    .prod-v2-meta-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        margin-bottom: 12px;
    }

    .prod-v2-badge-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.02em;
    }

    .prod-v2-badge-status--ok {
        background: #ecfdf5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }

    .prod-v2-badge-status--off {
        background: #fef2f2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    .prod-v2-badge-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
        display: inline-block;
    }

    .prod-v2-badge-cat {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 500;
        background: #f3f4f6;
        color: #4b5563;
        text-transform: capitalize;
    }

    .prod-v2-price-box {
        display: flex;
        flex-wrap: wrap;
        align-items: baseline;
        gap: 10px;
        padding-bottom: 14px;
        margin-bottom: 16px;
        border-bottom: 1px solid #e5e7eb;
    }

    .prod-v2-price-now {
        font-size: 30px;
        font-weight: 700;
        color: #111827;
        line-height: 1.1;
        letter-spacing: -0.02em;
    }

    .prod-v2-price-old {
        font-size: 16px;
        font-weight: 400;
        color: #9ca3af;
        text-decoration: line-through;
    }

    .prod-v2-price-off {
        display: inline-flex;
        align-items: center;
        padding: 3px 8px;
        border-radius: 6px;
        background: #dcfce7;
        color: #166534;
        font-size: 12px;
        font-weight: 700;
    }

    .cont-princ-product.prod-v2 p.prod-v2-short-desc {
        font-family: 'Poppins', sans-serif;
        font-size: 15px;
        font-weight: 400;
        line-height: 1.62;
        color: #4b5563;
        margin: 0 0 18px 0;
    }

    .prod-v2-specs-block {
        margin-bottom: 20px;
    }

    .cont-princ-product.prod-v2 h3.prod-v2-specs-title {
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #1a4189;
        margin: 0 0 10px 0;
    }

    .prod-v2-specs {
        width: 100%;
        border-collapse: collapse;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        overflow: hidden;
        font-size: 14px;
    }

    .prod-v2-specs tr {
        border-bottom: 1px solid #e5e7eb;
    }

    .prod-v2-specs tr:last-child {
        border-bottom: none;
    }

    .prod-v2-specs tr:nth-child(odd) {
        background: #f9fafb;
    }

    .prod-v2-specs th {
        width: 46%;
        padding: 9px 12px;
        font-weight: 600;
        color: #374151;
        text-align: left;
        vertical-align: middle;
    }

    .prod-v2-specs td {
        padding: 9px 12px;
        font-weight: 400;
        color: #111827;
        vertical-align: middle;
    }

    .prod-v2-ar-wrap {
        margin-bottom: 16px;
    }

    .prod-v2-ar-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 16px;
        border-radius: 8px;
        border: 1.5px solid #1a4189;
        background: #f4f7fc;
        color: #1a4189 !important;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .prod-v2-ar-btn:hover {
        background: #1a4189;
        color: #ffffff !important;
    }

    /* Caja de compra */
    .prod-v2-buybox {
        padding-top: 16px;
        border-top: 1px solid #e5e7eb;
    }

    .prod-v2-cart-form {
        display: flex;
        flex-wrap: wrap;
        align-items: stretch;
        gap: 12px;
        margin: 0;
    }

    .prod-v2-qty.quantity {
        float: none !important;
        margin: 0 !important;
        width: 126px !important;
        height: 46px !important;
        display: inline-flex;
        align-items: stretch;
        border: 1.5px solid #d1d5db;
        border-radius: 8px;
        overflow: hidden;
        background: #ffffff;
        flex-shrink: 0;
    }

    .prod-v2-qty.quantity .minus,
    .prod-v2-qty.quantity .plus {
        position: static !important;
        width: 38px !important;
        height: 100% !important;
        border: none !important;
        background: #f9fafb !important;
        color: #1f2937 !important;
        font-size: 18px !important;
        font-weight: 600 !important;
        line-height: 1 !important;
        padding: 0 !important;
        cursor: pointer;
        transition: background-color 0.14s ease;
    }

    .prod-v2-qty.quantity .minus:hover,
    .prod-v2-qty.quantity .plus:hover {
        background: #e5e7eb !important;
        color: #111827 !important;
    }

    .prod-v2-qty.quantity input.qty {
        position: static !important;
        width: 50px !important;
        height: 100% !important;
        border: none !important;
        border-left: 1px solid #e5e7eb !important;
        border-right: 1px solid #e5e7eb !important;
        text-align: center;
        font-family: 'Poppins', sans-serif;
        font-size: 15px !important;
        font-weight: 600 !important;
        color: #111827 !important;
        padding: 0 !important;
        margin: 0 !important;
        background: #ffffff !important;
    }

    .prod-v2-atc-btn {
        flex: 1;
        min-width: 190px;
        min-height: 46px;
        padding: 10px 22px;
        border: none;
        border-radius: 8px;
        background: #ffbb01;
        color: #111827;
        font-family: 'Poppins', sans-serif;
        font-size: 15px;
        font-weight: 700;
        letter-spacing: 0.01em;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: 0 2px 6px rgba(255, 187, 1, 0.35);
        transition: background-color 0.15s ease, transform 0.1s ease;
    }

    .prod-v2-atc-btn:hover {
        background: #eab308;
        color: #111827;
    }

    .prod-v2-atc-btn:active {
        transform: translateY(1px);
    }

    .prod-v2-expired {
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 14px 16px;
    }

    .cont-princ-product.prod-v2 .prod-v2-expired p {
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        line-height: 1.55;
        color: #4b5563;
        margin: 0 0 8px 0;
    }

    .prod-v2-wa-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 4px;
        padding: 10px 18px;
        border-radius: 8px;
        background: #25d366;
        color: #ffffff !important;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none !important;
    }

    .prod-v2-wa-btn:hover {
        background: #1ebe5d;
        color: #ffffff !important;
    }

    /* Pestañas inferiores modernas */
    .prod-v2-tabs {
        margin-top: 36px;
        padding-top: 24px;
        border-top: 1px solid #e5e7eb;
    }

    .prod-v2-tabs .nav-tabs {
        border-bottom: 2px solid #e5e7eb;
        gap: 4px;
    }

    .prod-v2-tabs .nav-tabs .nav-item {
        margin-bottom: -2px;
    }

    .prod-v2-tabs .nav-tabs .nav-link {
        border: none !important;
        border-bottom: 3px solid transparent !important;
        border-radius: 0 !important;
        background: transparent !important;
        padding: 10px 18px !important;
        font-family: 'Poppins', sans-serif;
        font-size: 13.5px !important;
        font-weight: 600 !important;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #6b7280 !important;
        transition: color 0.15s ease, border-color 0.15s ease;
    }

    .prod-v2-tabs .nav-tabs .nav-link:hover {
        color: #1a4189 !important;
    }

    .prod-v2-tabs .nav-tabs .nav-link.active {
        color: #1a4189 !important;
        border-bottom-color: #f2bc1c !important;
    }

    /* Estandarización tipográfica dentro de pestañas */
    .prod-v2-tab-panel {
        padding: 20px 0 6px 0;
        max-width: 860px;
        font-family: 'Poppins', sans-serif;
        font-size: 15px;
        font-weight: 400;
        line-height: 1.65;
        color: #374151;
    }

    .prod-v2-tab-panel > :first-child {
        margin-top: 0;
    }

    .cont-princ-product.prod-v2 .prod-v2-tab-panel p {
        font-family: 'Poppins', sans-serif;
        font-size: 15px;
        font-weight: 400;
        line-height: 1.65;
        color: #374151;
        margin: 0 0 10px 0;
    }

    .cont-princ-product.prod-v2 .prod-v2-tab-panel h1,
    .cont-princ-product.prod-v2 .prod-v2-tab-panel h2,
    .cont-princ-product.prod-v2 .prod-v2-tab-panel h3 {
        font-family: 'Poppins', sans-serif;
        font-size: 16px;
        font-weight: 700;
        line-height: 1.38;
        color: #1a4189;
        margin: 16px 0 6px 0;
    }

    .cont-princ-product.prod-v2 .prod-v2-tab-panel h4 {
        font-family: 'Poppins', sans-serif;
        font-size: 14.5px;
        font-weight: 600;
        line-height: 1.45;
        color: #1f2937;
        margin: 12px 0 4px 0;
    }

    .cont-princ-product.prod-v2 .prod-v2-tab-panel h4 a {
        font-size: 14px;
        font-weight: 500;
        color: #1a4189;
    }

    .cont-princ-product.prod-v2 .prod-v2-tab-panel h5,
    .cont-princ-product.prod-v2 .prod-v2-tab-panel h6 {
        font-family: 'Poppins', sans-serif;
        font-size: 14.5px;
        font-weight: 400;
        line-height: 1.6;
        color: #374151;
        margin: 0 0 5px 0;
    }

    .cont-princ-product.prod-v2 .prod-v2-tab-panel strong,
    .cont-princ-product.prod-v2 .prod-v2-tab-panel b {
        font-weight: 600;
        color: #111827;
    }

    .cont-princ-product.prod-v2 .prod-v2-tab-panel ul {
        list-style: disc;
        padding-left: 20px;
        margin: 0 0 12px 0;
    }

    .cont-princ-product.prod-v2 .prod-v2-tab-panel ol {
        list-style: decimal;
        padding-left: 20px;
        margin: 0 0 12px 0;
    }

    .cont-princ-product.prod-v2 .prod-v2-tab-panel li {
        font-family: 'Poppins', sans-serif;
        font-size: 14.5px;
        font-weight: 400;
        line-height: 1.6;
        color: #374151;
        margin-bottom: 4px;
    }

    .cont-princ-product.prod-v2 .prod-v2-tab-panel a {
        color: #1a4189;
        text-decoration: underline;
        overflow-wrap: anywhere;
        word-break: break-word;
    }

    .cont-princ-product.prod-v2 .prod-v2-tab-panel a:hover {
        color: #0b2e6b;
    }

    .cont-princ-product.prod-v2 .prod-v2-tab-panel img {
        max-width: 100%;
        height: auto;
    }

    .cont-princ-product.prod-v2 .prod-v2-tab-panel .ql-size-huge {
        font-size: 16.5px !important;
    }

    .cont-princ-product.prod-v2 .prod-v2-tab-panel .ql-size-large {
        font-size: 15.5px !important;
    }

    .cont-princ-product.prod-v2 .prod-v2-tab-panel .ql-size-small {
        font-size: 13px !important;
    }

    /* Productos relacionados */
    .prod-v2-rel {
        margin-top: 38px;
        padding-top: 26px;
        border-top: 1px solid #e5e7eb;
    }

    .cont-princ-product.prod-v2 h2.prod-v2-rel-title {
        font-family: 'Poppins', sans-serif;
        font-size: 18px;
        font-weight: 700;
        color: #111827;
        margin: 0 0 18px 0;
    }

    .prod-v2-rel-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
    }

    .prod-v2-rel-card {
        display: flex;
        flex-direction: column;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        background: #ffffff;
        overflow: hidden;
        text-decoration: none !important;
        transition: box-shadow 0.16s ease, border-color 0.16s ease, transform 0.16s ease;
    }

    .prod-v2-rel-card:hover {
        border-color: #cbd5e1;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
        transform: translateY(-2px);
    }

    .prod-v2-rel-img {
        width: 100%;
        aspect-ratio: 1 / 1;
        background: #f9fafb;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 12px;
        border-bottom: 1px solid #f1f5f9;
    }

    .prod-v2-rel-img img {
        max-width: 100%;
        max-height: 100%;
        width: auto;
        height: auto;
        object-fit: contain;
        display: block;
    }

    .prod-v2-rel-body {
        padding: 12px;
        display: flex;
        flex-direction: column;
        flex: 1;
        justify-content: space-between;
        gap: 8px;
    }

    .prod-v2-rel-name {
        font-size: 13.5px;
        font-weight: 600;
        line-height: 1.38;
        color: #1f2937;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .prod-v2-rel-prices {
        display: flex;
        align-items: baseline;
        gap: 6px;
        flex-wrap: wrap;
    }

    .prod-v2-rel-price {
        font-size: 15px;
        font-weight: 700;
        color: #1a4189;
    }

    .prod-v2-rel-old {
        font-size: 12px;
        color: #9ca3af;
        text-decoration: line-through;
    }

    @media (max-width: 991px) {
        .prod-v2-rel-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 767px) {
        .cont-princ-product.prod-v2 {
            padding: 18px 16px 28px 16px;
        }
        .cont-princ-product.prod-v2 h1.prod-v2-title {
            font-size: 21px;
            margin-bottom: 16px;
        }
        .prod-v2-price-now {
            font-size: 26px;
        }
        .prod-v2-tabs .nav-tabs .nav-link {
            padding: 9px 10px !important;
            font-size: 12px !important;
        }
        .prod-v2-info {
            margin-top: 18px;
        }
    }
</style>

@php
    $tieneOferta = (!empty($info_producto->precio2) && (float) $info_producto->precio2 > 0);
    $precioMostrar = $tieneOferta ? (float) $info_producto->precio2 : (float) $info_producto->precio;
    $precioAnterior = ($tieneOferta && (float) $info_producto->precio > $precioMostrar) ? (float) $info_producto->precio : 0;
    $porcentajeAhorro = ($precioAnterior > 0) ? (int) round((($precioAnterior - $precioMostrar) / $precioAnterior) * 100) : 0;

    $specsProducto = [];
    if (!empty($info_producto->modelo)) {
        $specsProducto[] = ['label' => 'Modelo', 'value' => trim($info_producto->modelo . ' ' . $info_producto->modelo_ref)];
    }
    if (!empty($info_producto->alto) && $info_producto->alto != '0.00') {
        $specsProducto[] = ['label' => 'Alto', 'value' => $info_producto->alto . ' m'];
    }
    if (!empty($info_producto->ancho) && $info_producto->ancho != '0.00') {
        $specsProducto[] = ['label' => 'Ancho', 'value' => $info_producto->ancho . ' m'];
    }
    if (!empty($info_producto->profundidad) && $info_producto->profundidad != '0.00') {
        $specsProducto[] = ['label' => 'Profundidad', 'value' => $info_producto->profundidad . ' m'];
    }
    if (!empty($info_producto->diametro) && $info_producto->diametro != '0.00') {
        $specsProducto[] = ['label' => 'Diámetro del caño', 'value' => $info_producto->diametro . ' mm'];
    }
    if (!empty($info_producto->peso_soportado) && $info_producto->peso_soportado != '0.00') {
        $specsProducto[] = ['label' => 'Peso máximo soportado', 'value' => $info_producto->peso_soportado . ' kg'];
    }
    if (!empty($info_producto->multiuso)) {
        $specsProducto[] = ['label' => 'Multiuso', 'value' => ucfirst($info_producto->multiuso)];
    }

    $tabDescHtml = \App\Utilidades::limpiarHtmlFicha($info_producto->descripcion_producto);
    $tabCaracHtml = \App\Utilidades::limpiarHtmlFicha($info_producto->caracteristicas_producto);
    $tabExtraHtml = \App\Utilidades::limpiarHtmlFicha($info_producto->extra_info_producto);

    $prodTabs = [];
    if (trim(strip_tags($tabDescHtml, '<img><table><iframe>')) !== '') {
        $prodTabs[] = ['id' => 'productDescription', 'titulo' => 'Descripción', 'html' => $tabDescHtml];
    }
    if (trim(strip_tags($tabCaracHtml, '<img><table><iframe>')) !== '') {
        $prodTabs[] = ['id' => 'productInfo', 'titulo' => 'Características', 'html' => $tabCaracHtml];
    }
    if (trim(strip_tags($tabExtraHtml, '<img><table><iframe>')) !== '') {
        $prodTabs[] = ['id' => 'productReviews', 'titulo' => 'Información adicional', 'html' => $tabExtraHtml];
    }
@endphp

<div class="container-md cont-princ-product prod-v2 shadow">
    {{-- SCRIPT PARA TIKTOK --}}
    @if ($info_producto->id_product == 1)
        <script>
            ttq.track('ViewContent', {
                "contents": [{
                    "content_id": "{{ $info_producto->id_product }}",
                    "content_type": "product",
                    "content_name": "{{ $info_producto->post_titulo }}"
                }],
                "value": 0,
                "currency": "MXN"
            });
        </script>
    @endif
    {{-- TERMINA SCRIPT PARA TIKTOK --}}

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        <script>
            ! function(f, b, e, v, n, t, s) {
                if (f.fbq) return;
                n = f.fbq = function() {
                    n.callMethod ?
                        n.callMethod.apply(n, arguments) : n.queue.push(arguments)
                };
                if (!f._fbq) f._fbq = n;
                n.push = n;
                n.loaded = !0;
                n.version = '2.0';
                n.queue = [];
                t = b.createElement(e);
                t.async = !0;
                t.src = v;
                s = b.getElementsByTagName(e)[0];
                s.parentNode.insertBefore(t, s)
            }(window, document, 'script',
                'https://connect.facebook.net/en_US/fbevents.js');
            fbq('init', '5243995428995951');
            fbq('track', 'AddToCart', {
                content_name: "{{ $info_producto->post_titulo }}",
                currency: 'MXN',
                value: '{{ $value }}'
            });
        </script>

        @if ($info_producto->id_product == 1)
            <script>
                ttq.track('AddToCart', {
                    "contents": [{
                        "content_id": "{{ $info_producto->id_product }}",
                        "content_type": "product",
                        "content_name": "{{ $info_producto->post_titulo }}"
                    }],
                    "value": 0,
                    "currency": "MXN"
                });
            </script>
        @endif
    @endif

    {{-- Breadcrumb --}}
    <nav class="prod-v2-breadcrumb" aria-label="Ruta de navegación">
        <a href="{{ url('/') }}">Inicio</a>
        <span class="prod-v2-breadcrumb-sep" aria-hidden="true">›</span>
        <a href="{{ url('/tienda') }}">Tienda</a>
        <span class="prod-v2-breadcrumb-sep" aria-hidden="true">›</span>
        <span class="prod-v2-breadcrumb-current">{{ $info_producto->post_titulo }}</span>
    </nav>

    <div class="row">
        {{-- Título --}}
        <div class="col-md-12">
            <h1 class="prod-v2-title">{{ $info_producto->post_titulo }}</h1>
        </div>

        {{-- Galería --}}
        <div class="col-md-6 mb-md-0">
            @include('web_andamios.tienda.detalle_productos.galeria_amazon')
            @if ($info_producto->id_product == 44)
                <div>
                    <video autoplay loop controls class="w-100 pt-3">
                        <source src="{{ url('/web/videos-productos/Andamio_Para_Tarima.mp4') }}" type="video/mp4">
                    </video>
                </div>
            @endif
        </div>

        @if ($info_producto->id_product == 42)
            <!-- Video 1 -->
            <div class="col-md-6">
                <div class="entry-summary position-relative">
                    <div class="video-card">
                        <div class="video-vertical">
                            <video class="video-vertical__media" controls preload="metadata"
                                poster="{{ url('/web/videos-productos/portadas/portada001.png') }}">
                                <source src="{{ url('/web/videos-productos/Video-Tarimas-Andamio-Ligeros.mp4') }}"
                                    type="video/mp4">
                                Tu navegador no soporta el video.
                            </video>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Video 2 -->
        @if ($info_producto->id_product == 70)
            <div class="col-md-6">
                <div class="entry-summary position-relative">
                    <div class="video-card">
                        <div class="video-vertical">
                            <video class="video-vertical__media" controls preload="metadata"
                                poster="{{ url('/web/videos-productos/portadas/portada-video-de-promo-3-andamios-2-plataformas-1-juego-de-ruedas-standard-a-9999.png') }}">
                                <source
                                    src="{{ url('/web/videos-productos/Video-pROMO-3-ANDAMIOS-SBT-6-JUEGO-DE-RUEDAS-PLATAFROMAS.mp4') }}"
                                    type="video/mp4">
                                Tu navegador no soporta el video.
                            </video>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- Información y compra --}}
        <div class="{{ isset($info_producto) && in_array($info_producto->id_product, [42, 70]) ? 'col-md-12 mt-4' : 'col-md-6' }}">
            <div class="prod-v2-info">
                <div class="prod-v2-meta-row">
                    @if ($info_producto->post_estatus == 3)
                        <span class="prod-v2-badge-status prod-v2-badge-status--off">
                            <span class="prod-v2-badge-dot" aria-hidden="true"></span> No disponible
                        </span>
                    @else
                        <span class="prod-v2-badge-status prod-v2-badge-status--ok">
                            <span class="prod-v2-badge-dot" aria-hidden="true"></span> Disponible
                        </span>
                    @endif

                    @if (!empty($info_producto->categoria))
                        <span class="prod-v2-badge-cat">{{ $info_producto->categoria }}</span>
                    @endif
                </div>

                <div class="prod-v2-price-box">
                    <span class="prod-v2-price-now">$ {{ number_format($precioMostrar, 2, '.', ',') }}</span>
                    @if ($precioAnterior > 0)
                        <span class="prod-v2-price-old">$ {{ number_format($precioAnterior, 2, '.', ',') }}</span>
                        @if ($porcentajeAhorro > 0)
                            <span class="prod-v2-price-off">-{{ $porcentajeAhorro }}%</span>
                        @endif
                    @endif
                </div>

                @if (!empty($info_producto->descripcion_corta))
                    <p class="prod-v2-short-desc">{{ $info_producto->descripcion_corta }}</p>
                @endif

                @if (count($specsProducto) > 0)
                    <div class="prod-v2-specs-block">
                        <h3 class="prod-v2-specs-title">Especificaciones</h3>
                        <table class="prod-v2-specs">
                            <tbody>
                                @foreach ($specsProducto as $spec)
                                    <tr>
                                        <th scope="row">{{ $spec['label'] }}</th>
                                        <td>{{ $spec['value'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                @if (!empty($info_producto->ar_enlace))
                    <div class="prod-v2-ar-wrap">
                        <a class="prod-v2-ar-btn" href="{{ $info_producto->ar_enlace }}" target="_blank" rel="noopener">
                            <i class="fa fa-cube" aria-hidden="true"></i>
                            Ver en Realidad Aumentada
                        </a>
                    </div>
                @endif

                <div class="prod-v2-buybox">
                    @if ($info_producto->post_estatus == 3)
                        <div class="prod-v2-expired">
                            <p><strong>¡Disculpe las molestias!</strong></p>
                            <p>Este producto/promoción ya no se encuentra disponible, pero puede contactarse con un asesor para brindarle una opción para ti.</p>
                            <a href="https://api.whatsapp.com/send?phone=+525519484708&amp;text=Hola,%20me%20interesa%20saber%20promociones%20vigentes%20de%20Andamios%20Ligeros"
                                class="prod-v2-wa-btn" target="_blank" rel="noopener">
                                <i class="fa fa-whatsapp" aria-hidden="true"></i> Contactar con asesor
                            </a>
                        </div>
                    @else
                        <form enctype="multipart/form-data" method="get" class="prod-v2-cart-form"
                            action="{{ route('post_carrito') }}">
                            <div class="quantity quantity-lg prod-v2-qty">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                                <input type="button" class="minus" value="-" aria-label="Disminuir cantidad">
                                <input type="text" class="input-text qty text" title="Cantidad" value="1"
                                    id="cantidad" name="cantidad" min="1" step="1">
                                <input type="button" class="plus" value="+" aria-label="Aumentar cantidad">
                                <input type="hidden" name="id_producto" value="{{ $info_producto->id_product }}">
                                <input type="hidden" name="imagen" value="{{ $info_producto->imagen_portada }}">
                                <input type="hidden" name="envio" value="{{ $info_producto->envio }}">
                                <input type="hidden" name="post_titulo" value="{{ $info_producto->post_titulo }}">
                                @if ($info_producto->precio2 and $info_producto->precio2 != 0.0)
                                    <input type="hidden" name="precio_prodcuto" value="{{ $info_producto->precio2 }}">
                                @else
                                    <input type="hidden" name="precio_prodcuto" value="{{ $info_producto->precio }}">
                                @endif
                            </div>
                            <button type="submit" class="prod-v2-atc-btn">
                                <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                                Agregar al carrito
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Pestañas de detalle --}}
    @if (count($prodTabs) > 0)
        <div class="prod-v2-tabs">
            <div id="description">
                <ul class="nav nav-tabs" role="tablist">
                    @foreach ($prodTabs as $idxTab => $tab)
                        <li class="nav-item">
                            <a class="nav-link {{ $idxTab === 0 ? 'active' : '' }}"
                                href="#{{ $tab['id'] }}"
                                data-toggle="tab"
                                role="tab"
                                aria-selected="{{ $idxTab === 0 ? 'true' : 'false' }}">
                                {{ $tab['titulo'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
                <div class="tab-content">
                    @foreach ($prodTabs as $idxTab => $tab)
                        <div class="tab-pane fade prod-v2-tab-panel {{ $idxTab === 0 ? 'show active' : '' }}"
                            id="{{ $tab['id'] }}"
                            role="tabpanel">
                            {!! $tab['html'] !!}
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    {{-- Productos relacionados --}}
    @if (!empty($info_productos_rel) && count($info_productos_rel) > 0)
        <section class="prod-v2-rel" aria-label="Productos relacionados">
            <h2 class="prod-v2-rel-title">También te puede interesar</h2>
            <div class="prod-v2-rel-grid">
                @foreach ($info_productos_rel as $rel)
                    @php
                        $relOferta = (!empty($rel->precio2) && (float) $rel->precio2 > 0);
                        $relPrecio = $relOferta ? (float) $rel->precio2 : (float) $rel->precio;
                        $relAnterior = ($relOferta && (float) $rel->precio > $relPrecio) ? (float) $rel->precio : 0;
                    @endphp
                    <a href="{{ url('/tienda/' . $rel->post_url) }}" class="prod-v2-rel-card">
                        <div class="prod-v2-rel-img">
                            @if (!empty($rel->imagen_portada))
                                <img src="{{ $rel->imagen_portada }}" alt="{{ $rel->post_titulo }}" loading="lazy">
                            @endif
                        </div>
                        <div class="prod-v2-rel-body">
                            <div class="prod-v2-rel-name">{{ $rel->post_titulo }}</div>
                            <div class="prod-v2-rel-prices">
                                <span class="prod-v2-rel-price">$ {{ number_format($relPrecio, 2, '.', ',') }}</span>
                                @if ($relAnterior > 0)
                                    <span class="prod-v2-rel-old">$ {{ number_format($relAnterior, 2, '.', ',') }}</span>
                                @endif
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</div>
