<?php
use App\Productos;
use App\DetalleProducto;
$primerIdProducto = !empty($idsproducts_unicos) ? (int) $idsproducts_unicos[0] : 0;
$info_det_producto = null;
if ($primerIdProducto > 0) {
    if (isset($productosPorId) && isset($productosPorId[$primerIdProducto])) {
        $info_det_producto = $productosPorId[$primerIdProducto];
    } else {
        $info_det_producto = DetalleProducto::where('id_producto', $primerIdProducto)->first();
    }
}

// Configuración de Colores
$color_azul = "#1a4189";
$color_amarillo = "#f2bc1c";

// --- FUNCIONES HELPER OPTIMIZADAS (RUTAS LOCALES JPEG CACHEADAS PARA DOMPDF) ---
if (!function_exists('obtenerImagenPdfOptimizada')) {
    function obtenerImagenPdfOptimizada($ruta_relativa_public) {
        return \App\Utilidades::obtenerImagenPdf($ruta_relativa_public);
    }
}

if (!function_exists('obtenerBannerCotizacionPdfOptimizado')) {
    function obtenerBannerCotizacionPdfOptimizado($ruta_relativa_public, $maxHeightPt = 320, $pageWidthPt = 540) {
        return \App\Utilidades::obtenerBannerCotizacionPdf($ruta_relativa_public, $maxHeightPt, $pageWidthPt);
    }
}

// Cálculo dinámico de altura máxima permitida para el banner en la página 1:
// Se permite que sea más alto del estándar siempre y cuando no desborde la página del PDF.
$num_productos = !$DetalleCotizaciones->isEmpty() ? count($DetalleCotizaciones) : 0;
$espacio_tabla = 25 + ($num_productos * 24);
$max_banner_height = max(115, 462 - $espacio_tabla);

// === PRE-CARGA DE IMÁGENES OPTIMIZADAS (RUTAS LOCALES, SIN BLOAT BASE64) ===
$logo_path    = obtenerImagenPdfOptimizada('cotizaciones/img/version-pdf/andamios.jpg');
$cinta_header = obtenerImagenPdfOptimizada('cotizaciones/img/version-pdf/Header-Cinta-de-Seguridad.jpg');
$cinta_footer = obtenerImagenPdfOptimizada('cotizaciones/img/version-pdf/COTIZACION-Cinta-Seguridad-Hecho-En-Mexico.jpg');
$logo_bbva    = obtenerImagenPdfOptimizada('cotizaciones/img/version-pdf/logo-bbva.jpg');

// QR Dinámico
$qr_andamios  = obtenerImagenPdfOptimizada('storage/qrs_cotizaciones/' . $cotizacionesRedes->id_cotizacion . '.png');

// Banner Dinámico (solo carga el banner por defecto si el producto no tiene banner propio)
$banner_producto = "";
if (!empty($info_det_producto->banner)) {
    $banner_producto = obtenerBannerCotizacionPdfOptimizado('storage/productos/banners/' . $info_det_producto->banner, $max_banner_height);
}
$banner_path = "";
if (!$banner_producto) {
    $banner_path = obtenerBannerCotizacionPdfOptimizado('cotizaciones/img/version-pdf/Banner-Andamios-Ligeros.jpg', $max_banner_height);
    $banner_producto = $banner_path;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Cotización {{ $cotizacionesRedes->cod_cotizacion }}</title>
    <style>
        /* Estilos Generales */
        body { font-family: sans-serif; margin: 0; padding: 0; font-size: 11px; color: #333; }
        
        /* Tablas Estructurales */
        table { width: 100%; border-collapse: collapse; border-spacing: 0; }
        td { vertical-align: top; padding: 2px; }
        
        /* Utilidades de Ancho */
        .w-100 { width: 100%; }
        .w-60 { width: 60%; }
        .w-50 { width: 50%; }
        .w-40 { width: 40%; }
        .w-25 { width: 25%; }
        
        /* Alineación */
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .text-justify { text-align: justify; }

        /* Títulos */
        .blue-title { 
            color: {{ $color_azul }}; 
            border-bottom: 2px solid {{ $color_amarillo }}; 
            font-size: 18px; 
            margin-bottom: 5px; 
            display: block; 
            font-weight: bold; 
            text-transform: uppercase;
        }
        
        .header-info p { margin: 2px 0; font-size: 10px; }

        /* Tabla de Productos */
        .table-coti { margin-top: 5px; }
        .table-coti thead th { 
            background-color: #f8f9fa; /* Fondo gris claro encabezado */
            color: {{ $color_azul }}; 
            font-weight: bold; 
            padding: 6px; 
            text-align: center; 
            font-size: 10px;
            text-transform: uppercase;
        }
        /* Línea azul debajo del header de la tabla de productos (estilo web) */
        .table-coti thead tr {
             border-bottom: 2px solid #aecfea; 
        }

        .table-coti tbody td { 
            border-bottom: 1px solid #eee; 
            padding: 8px; 
            text-align: center; 
            font-size: 10px;
            vertical-align: middle;
        }

        /* Tabla de Totales (Estilo Web: Fondo Amarillo Completo) */
        .tabla-total-container {
            background-color: #ffbb01; 
            border-radius: 0 0 10px 10px; 
            padding: 10px;
            color: #000;
        }
        .tabla-total table td { 
            padding: 4px 0; 
            font-size: 11px;
            border: none !important; /* Quitar bordes internos */
        }
        .total-row td {
            font-weight: bold;
            font-size: 14px;
            padding-top: 8px;
        }

        /* Sección Inferior (Condiciones + Pagos) */
        .bottom-section {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: auto;
        }

        .condiciones-text { font-size: 9px; line-height: 1.2; color: #555; margin-top: 5px; }
        
        .section-header { 
            border-bottom: 2px solid {{ $color_amarillo }}; 
            display: inline-block; 
            font-weight: bold; 
            margin-bottom: 5px; 
            font-size: 12px; 
            color: {{ $color_azul }};
        }

        /* Cintas: Altura fija para evitar estiramiento */
        .cinta-img {
            width: 100%;
            height: 5px; /* Altura delgada */
            display: block;
        }

        .page-break { page-break-after: always; }

        /* Banner de Cabecera: Proporción controlada */
        .banner-container {
            width: 100%;
            margin: 6px 0;
            text-align: center;
        }
        .cotizacion-banner {
            width: 100%;
            height: auto;
            display: block;
        }

        /* Enlaces */
        .link-anexo { color: #007bff; text-decoration: none; font-size: 9px; }

        /* Compactación y estandarización de HTML enriquecido en anexos */
        .anexo-html p { margin: 0 0 3px 0; }
        .anexo-html p:empty { display: none; }
        .anexo-html ul, .anexo-html ol { margin: 2px 0 4px 0; padding-left: 15px; }
        .anexo-html li { margin-bottom: 1px; }
        .anexo-html h1, .anexo-html h2 { margin: 5px 0 2px 0; font-size: 10.5px; font-weight: bold; color: {{ $color_azul }}; line-height: 1.25; }
        .anexo-html h3, .anexo-html h4, .anexo-html h5, .anexo-html h6 { margin: 4px 0 2px 0; font-size: 10px; font-weight: bold; color: #1f2937; line-height: 1.25; }
        .anexo-html .ql-size-huge, .anexo-html .ql-size-large { font-size: 10.5px; }
        .anexo-html .ql-size-small { font-size: 8.8px; }
    </style>
</head>
<body>

    <table>
        <tr>
            <td class="w-60">
                <div class="blue-title">COTIZACIÓN {{ $cotizacionesRedes->cod_cotizacion }}</div>
                <div class="header-info">
                    <table>
                        <tr>
                            <td>
                                <p><b>FECHA:</b> {{ $cotizacionesRedes->fecha_formato }}</p>
                                <p><b>ATENCIÓN:</b> {{ !empty($infoCliente->nombrecl) ? $infoCliente->nombrecl : 'PUBLICO GENERAL' }}</p>
                            </td>
                            <td>
                                <p><b>PROYECTO:</b> {{ !empty($cotizacionesRedes->proyecto) ? $cotizacionesRedes->proyecto : 'N/A' }}</p>
                                <p><b>CONSTRUCTORA:</b> {{ !empty($cotizacionesRedes->constructora) ? $cotizacionesRedes->constructora : 'N/A' }}</p>
                            </td>
                        </tr>
                    </table>
                </div>
            </td>
            <td class="w-40 text-center">
                @if($logo_path) 
                    <img style="width: 150px;" src="{{ $logo_path }}"> 
                @endif
                <p style="font-weight: bold; color: #666; margin: 0; font-size: 8px;">50% más ligero, misma resistencia.</p>
            </td>
        </tr>
    </table>

    <div style="margin-top: 5px;">
        @if($cinta_header) <img src="{{ $cinta_header }}" class="cinta-img"> @endif
    </div>

    <div class="banner-container">
        @if (!empty($banner_producto))
            <img src="{{ $banner_producto }}" alt="banner" class="cotizacion-banner">
        @elseif($banner_path) 
            <img src="{{ $banner_path }}" alt="banner" class="cotizacion-banner"> 
        @endif
    </div>

    <table class="table-coti">
        <thead>
            <tr>
                <th width="10%">CANTIDAD</th>
                <th width="45%">PRODUCTO</th>
                <th width="15%">DESCRIPCIÓN</th>
                <th width="15%">PRECIO UNITARIO</th>
                <th width="15%">TOTAL</th>
            </tr>
        </thead>
        <tbody>
            @if (!$DetalleCotizaciones->isEmpty())
                @foreach ($DetalleCotizaciones as $item)
                    <tr>
                        <td>{{ $item->cantidad }}</td>
                        <td class="text-left">
                            <b>{{ $item->nombre_producto }}</b>
                            @if ($item->tipo_cobro == 'm2')
                                <br><small>Medidas: {{ $item->alto }} x {{ $item->largo }}</small>
                            @endif
                        </td>
                        <td><span class="link-anexo">ANEXO {{ $item->SKU }}</span></td>
                        <td>
                            @if (!empty($cotizacionesRedes->tipo_cotizacion) and $cotizacionesRedes->tipo_cotizacion == 'Renta')
                                <?php $costo = !empty($item->precio_comercial) ? $item->precio_comercial * 0.01 : $item->precio_unit; ?>
                                ${{ number_format($costo, 2) }}
                            @else
                                ${{ number_format($item->precio_unit, 2) }}
                            @endif
                        </td>
                        <td><b>${{ number_format($item->total_ind, 2) }}</b></td>
                    </tr>
                @endforeach
            @else 
                <tr><td colspan="5">No hay productos registrados.</td></tr>
            @endif
        </tbody>
    </table>

    <div class="bottom-section">
        
        @if($cinta_header) <img src="{{ $cinta_header }}" class="cinta-img" style="border-radius: 0 10px 0 0;"> @endif

        <table style="width: 100%;">
            <tr>
                <td width="42%" style="vertical-align: middle;">
                    @include('app_redes.modulos.cotizador.crea_pdf.datos_pago_bbva_pdf', [
                        'bbva_td_width' => '70px',
                        'bbva_img_width' => '64px',
                        'tit_font_size' => '10px',
                        'txt_font_size' => '8.4px',
                    ])
                </td>

                <td width="18%" style="vertical-align: middle; text-align: center;">
                    @if($qr_andamios) <img src="{{ $qr_andamios }}" style="width: 90px;"> @endif
                </td>

                <td width="40%" style="vertical-align: top; margin-top: -2px">
                    @php
                        $subtotal_coti = (float)$cotizacionesRedes->subtotal;
                        $desc_coti = (float)($cotizacionesRedes->descuento_aplicado ?? 0);
                        $envio_coti = (float)($cotizacionesRedes->envio ?? 0);
                        $iva_coti = (float)($cotizacionesRedes->iva ?? 0);
                        $prod_subtotal_coti = max(0, $subtotal_coti - $envio_coti + $desc_coti);
                        $total_coti = round($subtotal_coti + $iva_coti, 2);
                    @endphp
                    <div class="tabla-total-container">
                        <table class="tabla-total">
                            <tr>
                                <td class="text-left">SUBTOTAL</td>
                                <td class="text-right">${{ number_format($prod_subtotal_coti, 2) }}</td>
                            </tr>
                            @if ($cotizacionesRedes->descuento_aplicado > 0)
                            <tr>
                                <td class="text-left">DESCUENTO</td>
                                <td class="text-right">- ${{ number_format($cotizacionesRedes->descuento_aplicado, 2) }}</td>
                            </tr>
                            @endif
                            @if ($cotizacionesRedes->envio > 0)
                            <tr>
                                <td class="text-left">ENVÍO</td>
                                <td class="text-right">${{ number_format($cotizacionesRedes->envio, 2) }}</td>
                            </tr>
                            @endif
                            <tr>
                                <td class="text-left">IVA</td>
                                <td class="text-right">${{ number_format($cotizacionesRedes->iva, 2) }}</td>
                            </tr>
                            <tr class="total-row">
                                <td class="text-left">TOTAL</td>
                                <td class="text-right">${{ number_format($total_coti, 2) }}</td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>
        </table>

        <div style="margin-top: 15px; border-top: 1px solid #eee; padding-top: 10px;">
            <b style="color: {{ $color_azul }}; font-size: 11px;">CONDICIONES</b>
            <div class="condiciones-text">
                @if (!empty($cotizacionesRedes->configuracion))
                    {!! $cotizacionesRedes->configuracion !!}
                @else
                    <table width="100%">
                        <tr>
                            <td width="50%">
                                • Pago en una sola exhibición<br>
                                • Aceptamos anticipos, saldos para la liberación y/o entrega
                            </td>
                            <td width="50%">
                                • Precios vigentes para el mes en curso<br>
                                • * Verifica cobertura<br>
                                • * Aplican restricciones
                            </td>
                        </tr>
                    </table>
                @endif
            </div>
        </div>

        <div style="margin-top: 10px;">
            @if($cinta_footer) <img src="{{ $cinta_footer }}" style="width: 100%;"> @endif
        </div>
    </div>

    <div class="page-break"></div>

    @if (!empty($cotizacionesRedes->tipo_cotizacion) and $cotizacionesRedes->tipo_cotizacion == 'Renta')
         <div style="position: relative; height: 100%;">
            <table>
                <tr>
                    <td class="w-60">
                        <div class="blue-title">CONTRATO DE ALQUILER</div>
                        <div style="font-size: 14px; color: #666;">Andamios Ligeros</div>
                    </td>
                    <td class="w-40 text-center">
                         @if($logo_path) <img style="width: 120px;" src="{{ $logo_path }}"> @endif
                    </td>
                </tr>
            </table>
            
            <div style="margin-top:20px; font-size: 11px; text-align: justify;">
                <p>El propietario de los andamios metálicos ofrece lo siguiente: (Ver Hoja 1). El valor total de la contrata de alquiler asciende a la suma acordada. En caso de pérdida o deterioro de los andamios, los contratistas se hacen responsables.</p>
                <br>
                <table width="100%">
                    <tr>
                        <td class="w-50">
                            <b style="color: {{ $color_azul }};">REQUISITOS PERSONA FÍSICA</b>
                            <ul>
                                <li>Orden de Compra</li>
                                <li>Constancia Fiscal / RFC</li>
                                <li>INE Vigente</li>
                                <li>Comprobante Domicilio</li>
                            </ul>
                        </td>
                        <td class="w-50">
                            <b style="color: {{ $color_azul }};">REQUISITOS PERSONA MORAL</b>
                            <ul>
                                <li>Orden de Compra</li>
                                <li>Constancia Fiscal / RFC</li>
                                <li>Acta Constitutiva</li>
                                <li>INE Representante Legal</li>
                            </ul>
                        </td>
                    </tr>
                </table>
            </div>

            <div class="bottom-section" style="position: absolute; bottom: 0;">
                <div style="width: 310px; margin: 0 auto;">
                    @include('app_redes.modulos.cotizador.crea_pdf.datos_pago_bbva_pdf', [
                        'bbva_td_width' => '88px',
                        'bbva_img_width' => '80px',
                        'tit_font_size' => '11px',
                        'txt_font_size' => '9.5px',
                    ])
                </div>
                <div style="margin-top: 10px;">
                    @if($cinta_footer) <img src="{{ $cinta_footer }}" style="width: 100%;"> @endif
                </div>
             </div>
         </div>
    @else
        <?php 
            $contador = 0;
            $total = count($idsproducts_unicos);
        ?>
        @foreach ($idsproducts_unicos as $id_prod)
            <?php
            $contador++;
            if (isset($productosPorId) && isset($productosPorId[(int) $id_prod])) {
                $producto = $productosPorId[(int) $id_prod];
            } else {
                $producto = Productos::join('detalle_producto', 'detalle_producto.id_producto', '=', 'productos.id_producto')
                            ->where('productos.id_producto', $id_prod)
                            ->first();
            }
            if (!$producto) {
                continue;
            }
            
            // === LÓGICA DE IMAGEN DE PRODUCTO OPTIMIZADA (JPEG REDIMENSIONADO Y CACHEADO) ===
            $ruta_img = "";
            if (!empty($producto->imagen)) {
                $ruta_img = obtenerImagenPdfOptimizada('storage/productos/' . $producto->id_producto . '/' . $producto->imagen);
            }
            $descPdf = \App\Utilidades::limpiarHtmlFicha($producto->descripcion_producto);
            $caracPdf = \App\Utilidades::limpiarHtmlFicha($producto->caracteristicas_producto);
            $extraPdf = \App\Utilidades::limpiarHtmlFicha($producto->extra_info_producto);
            ?>

            <div style="position: relative; padding-bottom: 125px;">
                <table>
                    <tr>
                        <td class="w-60">
                            <div class="blue-title">ANEXO ({{ $producto->SKU }})</div>
                            <div style="font-size: 12.5px; color: #666;">{{ $producto->nombre_p }}</div>
                        </td>
                        <td class="w-40 text-center">
                            @if($logo_path) <img style="width: 110px;" src="{{ $logo_path }}"> @endif
                        </td>
                    </tr>
                </table>
                @if($cinta_header) <img src="{{ $cinta_header }}" class="cinta-img" style="margin: 5px 0 8px 0;"> @endif

                {{-- Imagen principal + Descripción (apilada si la descripción es extensa) --}}
                <?php
                    $textoDescPlano = trim(strip_tags($descPdf));
                    $descEsLargaPdf = (strlen($textoDescPlano) > 480 || preg_match('/<h[1-6]\b/i', $descPdf));
                ?>
                @if($ruta_img && !$descEsLargaPdf)
                    <table style="width: 100%; margin-bottom: 6px;">
                        <tr>
                            <td style="width: 38%; vertical-align: top; border: 1px solid #e2e8f0; background-color: #f8fafc; padding: 5px; text-align: center;">
                                <img src="{{ $ruta_img }}" style="width: 175px; max-height: 162px; height: auto;">
                            </td>
                            <td style="width: 62%; vertical-align: top; padding-left: 10px;">
                                <div class="section-header" style="font-size: 11px; margin-bottom: 3px;">DESCRIPCIÓN</div>
                                <div class="text-justify anexo-html" style="font-size: 9.8px; line-height: 1.26;">
                                    {!! $descPdf !!}
                                </div>
                            </td>
                        </tr>
                    </table>
                @else
                    @if($ruta_img)
                        <table style="width: 100%; margin-bottom: 6px;">
                            <tr>
                                <td style="border: 1px solid #e2e8f0; background-color: #f8fafc; padding: 5px; text-align: center;">
                                    <img src="{{ $ruta_img }}" style="width: 185px; max-height: 145px; height: auto;">
                                </td>
                            </tr>
                        </table>
                    @endif
                    @if(trim(strip_tags($descPdf, '<img><table>')) !== '')
                        <div style="margin-bottom: 6px;">
                            <div class="section-header" style="font-size: 11px; margin-bottom: 3px;">DESCRIPCIÓN</div>
                            <div class="text-justify anexo-html" style="font-size: 9.8px; line-height: 1.26;">
                                {!! $descPdf !!}
                            </div>
                        </div>
                    @endif
                @endif

                {{-- Características e Información adicional --}}
                <?php
                    $tieneCaracPdf = trim(strip_tags($caracPdf, '<img><table>')) !== '';
                    $tieneExtraPdf = trim(strip_tags($extraPdf, '<img><table>')) !== '';
                ?>
                @if($tieneCaracPdf && $tieneExtraPdf)
                    <table style="width: 100%; margin-bottom: 6px;">
                        <tr>
                            <td style="width: 50%; vertical-align: top; padding-right: 10px;">
                                <div class="section-header" style="font-size: 11px; margin-bottom: 3px;">CARACTERÍSTICAS</div>
                                <div class="anexo-html" style="font-size: 9.5px; line-height: 1.24;">{!! $caracPdf !!}</div>
                            </td>
                            <td style="width: 50%; vertical-align: top; padding-left: 10px; border-left: 1px solid #e2e8f0;">
                                <div class="section-header" style="font-size: 11px; margin-bottom: 3px;">INFORMACIÓN ADICIONAL</div>
                                <div class="anexo-html" style="font-size: 9.5px; line-height: 1.24;">{!! $extraPdf !!}</div>
                            </td>
                        </tr>
                    </table>
                @elseif($tieneCaracPdf)
                    <div style="margin-bottom: 6px;">
                        <div class="section-header" style="font-size: 11px; margin-bottom: 3px;">CARACTERÍSTICAS</div>
                        <div class="anexo-html" style="font-size: 9.8px; line-height: 1.26;">{!! $caracPdf !!}</div>
                    </div>
                @elseif($tieneExtraPdf)
                    <div style="margin-bottom: 6px;">
                        <div class="section-header" style="font-size: 11px; margin-bottom: 3px;">INFORMACIÓN ADICIONAL</div>
                        <div class="anexo-html" style="font-size: 9.8px; line-height: 1.26;">{!! $extraPdf !!}</div>
                    </div>
                @endif

                {{-- Recuadro Ver galería completa en web --}}
                <table style="width: 100%; border: 1px solid #cbd5e1; background-color: #f8fafc; margin-top: 4px;">
                    <tr>
                        @if(!empty($qr_andamios))
                            <td style="width: 64px; padding: 5px 7px; vertical-align: middle; text-align: center;">
                                <img src="{{ $qr_andamios }}" style="width: 54px; height: 54px;">
                            </td>
                        @endif
                        <td style="padding: 5px 9px; vertical-align: middle; font-size: 9px; color: #334155; line-height: 1.28;">
                            <div style="font-weight: bold; color: {{ $color_azul }}; font-size: 9.8px; margin-bottom: 2px;">
                                Ver galería completa
                            </div>
                            Consulta más imágenes y la ficha interactiva de este producto en la versión web de tu cotización:
                            <br>
                            <a href="{{ url('cotizaciones/andamios-ligeros/' . $cotizacionesRedes->ruta_encrypt) }}#{{ $producto->SKU }}" style="color: {{ $color_azul }}; font-weight: bold; text-decoration: underline;">
                                Ver ficha web ({{ $producto->SKU }})
                            </a>
                        </td>
                    </tr>
                </table>

                <div class="bottom-section">
                    <div style="width: 310px; margin: 0 auto;">
                        @include('app_redes.modulos.cotizador.crea_pdf.datos_pago_bbva_pdf', [
                            'bbva_td_width' => '88px',
                            'bbva_img_width' => '80px',
                            'tit_font_size' => '11px',
                            'txt_font_size' => '9.5px',
                        ])
                    </div>

                    <div style="margin-top: 10px;">
                        @if($cinta_footer) <img src="{{ $cinta_footer }}" style="width: 100%;"> @endif
                    </div>
                </div>
            </div>
            
            @if ($contador < $total)
                <div class="page-break"></div>
            @endif

        @endforeach
    @endif

</body>
</html>