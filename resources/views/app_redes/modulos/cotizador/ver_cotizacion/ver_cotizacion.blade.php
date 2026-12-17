@php
    use App\DetalleProducto;
    $info_det_producto = DetalleProducto::where('id_producto', $idsproducts_unicos[0])->first();

    // Restauramos todos tus giros originales
    if ($cotizacionesRedes->giro_empresa == 'ra') {
        $bg_color = '#d4b2d3';
        $ruta_logo = url('cotizaciones/img/logo-redes.png');
    } elseif ($cotizacionesRedes->giro_empresa == 'rp') {
        $bg_color = '#ddd';
        $ruta_logo = url('cotizaciones/img/redes-perimetrales-logotipo-cotizaion.jpeg');
    } elseif ($cotizacionesRedes->giro_empresa == 'sg') {
        $bg_color = '#7ec25c';
        $ruta_logo = url('cotizaciones/img/logo-scoregol-largo.svg');
    } elseif ($cotizacionesRedes->giro_empresa == 'al') {
        $bg_color = '#7ea7ff !important';
        $ruta_logo = url('cotizaciones/img/andamios.png');
    }
@endphp

@extends('layouts.vista_cotizador')

@section('css')
    <title>📋 Cotización {{ $cotizacionesRedes->cod_cotizacion }} | ANDAMIOS LIGEROS</title>
    <meta property="og:image"
        content="{{ url('storage/productos') }}/{{ $info_det_producto->id_producto }}/{{ $info_det_producto->imagen }}" />

    <meta property="og:image:secure_url"
        content="{{ url('storage/productos') }}/{{ $info_det_producto->id_producto }}/{{ $info_det_producto->imagen }}" />

    <meta property="og:title"
        content="📋✅ Cotización {{ !empty($cotizacionesRedes->tipo_cotizacion) ? $cotizacionesRedes->tipo_cotizacion : '' }} - {{ !empty($cotizacionesRedes->cod_cotizacion) ? $cotizacionesRedes->cod_cotizacion : '' }} | ANDAMIOS LIGEROS" />


    <style>
        /* Ajustes de legibilidad y estructura */
        .cont-secciones-cotizaciones::after,
        .cont-secciones-cotizaciones::before {
            display: none !important;
        }

        .coti-container {
            background: white;
            padding: 0;
            margin-bottom: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            max-width: 900px;
            margin-right: auto !important;
            margin-left: auto !important;
        }

        .coti-body {
            padding: 20px;
        }

        .blue-title {
            color: #1a4189;
            border-bottom: 2px solid #f2bc1c;
            display: inline-block;
            width: 100%;
            margin: 0;
            margin-bottom: 5px;
        }

        .text-blue {
            color: #1a4189;
            font-weight: bold;
        }

        /* Tabla estilizada */
        .table-responsive-coti {
            margin-bottom: 16px;
        }

        .table-coti {
            margin-bottom: 0;
            font-variant-numeric: tabular-nums;
        }

        .table-coti thead {
            background-color: #eef2f8;
            color: #1a4189;
            font-weight: bold;
        }

        .table-coti thead td,
        .table-coti thead th {
            font-size: 12px;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            padding: 10px 12px;
            border-bottom: 2px solid #1a4189 !important;
            border-top: 1px solid #d5dbe7 !important;
            white-space: nowrap;
        }

        .table-coti tbody tr {
            border-bottom: 1px solid #e5e9f2;
            transition: background-color 0.14s ease;
        }

        .table-coti tbody tr:nth-child(even) {
            background-color: #f8fafd;
        }

        .table-coti tbody tr:hover {
            background-color: #eef4fc;
        }

        .table-coti tbody td {
            vertical-align: middle !important;
            padding: 11px 12px;
        }

        .coti-qty-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 30px;
            padding: 2px 9px;
            border-radius: 4px;
            background: #e6eefb;
            color: #1a4189;
            font-size: 14px;
            font-weight: 700;
        }

        .coti-prod-header {
            display: block;
        }

        .coti-mobile-label {
            display: none;
        }

        .coti-mobile-thumb {
            display: none;
        }

        .coti-anexo-link {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 9px;
            border-radius: 4px;
            background: #eef4fc;
            border: 1px solid #c5d6ef;
            color: #1a4189 !important;
            font-weight: 600;
            font-size: 12px;
            text-decoration: none !important;
            transition: background-color 0.14s ease, border-color 0.14s ease, color 0.14s ease;
            white-space: nowrap;
        }

        .coti-anexo-link:hover {
            background: #1a4189;
            border-color: #1a4189;
            color: #ffffff !important;
        }

        /* =====================================================================
           TARJETA BBVA + ENLACE DE PAGO SEGURO
           ===================================================================== */
        .coti-bbva-card-surface {
            position: relative;
            overflow: hidden;
            padding: 11px 13px;
            border-radius: 8px;
            background: #f8fafd;
            border: 1px solid #d5e1f2;
            border-left: 4px solid #1a4189;
            color: #171921;
            box-shadow: 0 2px 6px rgba(26, 65, 137, 0.05);
        }

        .coti-bbva-card-head {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 8px;
            padding-bottom: 7px;
            border-bottom: 1px solid #e2eaf5;
        }

        .coti-bbva-brand-owner {
            display: flex;
            align-items: center;
            gap: 9px;
            min-width: 0;
            flex: 1;
        }

        .coti-bbva-head-divider {
            width: 1px;
            height: 22px;
            background: #cbd8eb;
            flex-shrink: 0;
        }

        .coti-bbva-owner-text {
            min-width: 0;
            line-height: 1.15;
        }

        .coti-bbva-owner-val {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: #1a4189;
            letter-spacing: 0.02em;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .coti-bank-logo {
            height: 16px;
            width: auto;
            display: block;
            object-fit: contain;
            flex-shrink: 0;
        }

        .coti-bbva-chip-pill {
            padding: 2px 7px;
            border-radius: 3px;
            background: #e8f0fc;
            border: 1px solid #c5d6ef;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #1a4189;
            white-space: nowrap;
        }

        .coti-bank-fields {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .coti-bank-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 5px 10px;
            background: #ffffff;
            border: 1px solid #e2eaf5;
            border-radius: 6px;
        }

        .coti-bank-field-text {
            min-width: 0;
        }

        .coti-bank-label {
            display: block;
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #64748b;
            line-height: 1.05;
            margin-bottom: 1px;
        }

        .coti-bank-val {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #171921;
            font-variant-numeric: tabular-nums;
            letter-spacing: 0.02em;
            word-break: break-word;
            line-height: 1.25;
        }

        .coti-copy-btn {
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 9px;
            border-radius: 4px;
            border: 1px solid #c5d6ef;
            background: #eef4fc;
            color: #1a4189;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.14s ease;
        }

        .coti-copy-btn:hover {
            background: #1a4189;
            border-color: #1a4189;
            color: #ffffff;
            transform: translateY(-1px);
        }

        .coti-copy-btn.copied {
            background: #15803d;
            border-color: #15803d;
            color: #ffffff;
        }

        .coti-secure-pay-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            width: 100%;
            padding: 9px 14px;
            border-radius: 6px;
            background: linear-gradient(135deg, #1a4189 0%, #14346f 100%);
            border: 1px solid #1a4189;
            color: #ffffff !important;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none !important;
            cursor: pointer;
            box-shadow: 0 3px 10px rgba(26, 65, 137, 0.22);
            transition: all 0.16s ease;
        }

        .coti-secure-pay-link:hover,
        .coti-secure-pay-link:focus {
            background: linear-gradient(135deg, #14346f 0%, #0f2857 100%);
            border-color: #14346f;
            color: #ffffff !important;
            text-decoration: none !important;
            transform: translateY(-1px);
            box-shadow: 0 5px 14px rgba(26, 65, 137, 0.3);
        }

        .coti-secure-pay-link .fa-lock {
            color: #f2bc1c;
            font-size: 13px;
        }

        .coti-secure-pay-arrow {
            font-size: 15px;
            color: rgba(255, 255, 255, 0.85);
            transition: transform 0.16s ease;
        }

        .coti-secure-pay-link:hover .coti-secure-pay-arrow {
            transform: translateX(2px);
        }

        .coti-secure-pay-wrap {
            margin-top: 14px;
            width: 100%;
        }

        @media (min-width: 992px) {
            .coti-pago-row {
                display: flex;
                align-items: stretch;
            }

            .coti-pago-row::before,
            .coti-pago-row::after {
                display: none !important;
            }

            .coti-pago-right-col {
                display: flex;
                flex-direction: column;
                justify-content: space-between;
            }
        }

        /* Columnas de condiciones (a lo ancho, estilo mallasanticaidas) */
        .coti-condiciones.footer-content {
            padding-bottom: 78px;
        }

        .coti-condiciones-body {
            font-size: 13px;
            line-height: 1.52;
            color: #374151;
        }

        .coti-condiciones-body p {
            margin: 0 0 7px;
        }

        .coti-condiciones-body p:empty {
            display: none;
        }

        .coti-condiciones-body ul,
        .coti-condiciones-body ol {
            padding-left: 18px;
            margin: 0 0 7px;
        }

        .coti-condiciones-body li {
            margin-bottom: 4px;
        }

        .coti-condiciones-body p,
        .coti-condiciones-body li {
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .texto-columnas {
            column-count: 2;
            column-gap: 28px;
            column-rule: 1px solid #e5e9f2;
            column-fill: balance;
        }

        .texto-columnas--3 {
            column-count: 3;
        }

        @media (max-width: 960px) {
            .texto-columnas--3 {
                column-count: 2;
            }
        }

        @media (max-width: 767px) {
            .coti-body {
                padding: 15px;
            }

            .texto-columnas {
                column-count: 1 !important;
                column-rule: none;
            }

            .res-center {
                text-align: center !important;
            }

            .res-mt {
                margin-top: 15px;
            }

            /* Tarjetas apiladas para productos en móvil (sin scroll de tabla) */
            .table-responsive-coti {
                overflow: visible !important;
                border: 0 !important;
                margin-bottom: 14px;
            }

            .table-coti,
            .table-coti tbody {
                display: block;
                width: 100%;
            }

            .table-coti thead {
                display: none;
            }

            .table-coti tbody tr:not(.coti-empty-tr) {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 9px 12px;
                background: #ffffff !important;
                border: 1px solid #d5dbe7;
                border-left: 4px solid #1a4189;
                border-radius: 8px;
                padding: 12px 12px 10px;
                margin-bottom: 12px;
                box-shadow: 0 2px 8px rgba(26, 65, 137, 0.07);
            }

            .table-coti tbody tr:last-child {
                margin-bottom: 0;
            }

            .table-coti tbody tr:not(.coti-empty-tr) td {
                display: flex;
                flex-direction: column;
                align-items: flex-start !important;
                text-align: left !important;
                padding: 0 !important;
                border: 0 !important;
                white-space: normal !important;
            }

            .table-coti tbody tr:not(.coti-empty-tr) td::before {
                content: attr(data-label);
                font-size: 10px;
                font-weight: 700;
                letter-spacing: 0.08em;
                text-transform: uppercase;
                color: #5e6678;
                margin-bottom: 3px;
            }

            .table-coti tbody td.coti-td-producto {
                grid-column: 1 / -1;
                order: 1;
                padding-bottom: 9px !important;
                border-bottom: 1px solid #e5e9f2 !important;
            }

            .table-coti tbody td.coti-td-producto::before {
                display: none;
            }

            .coti-prod-header {
                display: flex;
                align-items: flex-start;
                justify-content: space-between;
                gap: 10px;
                width: 100%;
            }

            .coti-prod-info {
                flex: 1;
                min-width: 0;
                text-align: left;
            }

            .coti-mobile-label {
                display: block;
                font-size: 10px;
                font-weight: 700;
                letter-spacing: 0.08em;
                text-transform: uppercase;
                color: #5e6678;
                margin-bottom: 3px;
            }

            .coti-mobile-thumb {
                display: flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
                width: 60px;
                height: 60px;
                padding: 3px;
                border-radius: 8px;
                border: 1px solid #cfd9e8;
                background: #f8fafc;
                overflow: hidden;
                box-shadow: 0 2px 6px rgba(26, 65, 137, 0.1);
                transition: border-color 0.15s ease, transform 0.15s ease;
            }

            .coti-mobile-thumb:hover,
            .coti-mobile-thumb:active {
                border-color: #1a4189;
                transform: scale(1.03);
            }

            .coti-mobile-thumb img {
                width: 100%;
                height: 100%;
                object-fit: contain;
                display: block;
            }

            .table-coti tbody td.coti-td-descripcion {
                grid-column: 1 / -1;
                order: 2;
            }

            .table-coti tbody td.coti-td-cantidad {
                order: 3;
            }

            .table-coti tbody td.coti-td-punit {
                order: 4;
                font-weight: 600;
                color: #374151;
            }

            .table-coti tbody td.coti-td-total {
                grid-column: 1 / -1;
                order: 5;
                flex-direction: row;
                align-items: center !important;
                justify-content: space-between;
                padding-top: 8px !important;
                margin-top: 2px;
                border-top: 1px dashed #d5dbe7 !important;
                font-size: 16px;
                color: #1a4189;
            }

            .table-coti tbody td.coti-td-total::before {
                margin-bottom: 0;
                font-size: 11px;
            }

            .table-coti tbody tr.coti-empty-tr {
                display: block;
                border: 1px solid #d5dbe7;
                border-radius: 8px;
                padding: 16px;
                text-align: center;
                background: #ffffff;
            }

            .table-coti tbody tr.coti-empty-tr td {
                display: block;
                padding: 0;
                border: 0;
            }

            .coti-bbva-card-surface {
                padding: 13px;
            }
        }

        /* SECCIÓN ESTILOS LOADER */

        #pdf-loader-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: #1a418957;
            backdrop-filter: blur(4px);
            z-index: 999999;
            display: none;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
        }

        /* Tarjeta Blanca */
        .loader-modal {
            background: white;
            width: 90%;
            max-width: 480px;
            padding: 40px 30px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            text-align: center;
            position: relative;
            animation: slideUp 0.3s ease-out;
        }

        /* Botón cerrar */
        .loader-close {
            position: absolute;
            top: 15px;
            right: 20px;
            font-size: 24px;
            color: #999;
            cursor: pointer;
        }

        .loader-close:hover {
            color: #555;
        }

        /* Texto */
        .loader-title {
            color: #2c3e50;
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 30px;
            margin-top: 0;
        }

        .loader-desc {
            color: #1a4189;
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 8px;
            line-height: 1.4;
            min-height: 24px;
            transition: opacity 0.18s ease;
        }

        .loader-subtext {
            color: #64748b;
            font-size: 13.5px;
            margin-bottom: 18px;
            min-height: 20px;
        }

        .loader-steps {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 6px;
        }

        .loader-step-dot {
            height: 6px;
            width: 28px;
            border-radius: 999px;
            background: #e2e8f0;
            transition: background-color 0.25s ease, width 0.25s ease;
        }

        .loader-step-dot.is-active {
            background: #1a4189;
            width: 38px;
        }

        .loader-step-dot.is-done {
            background: #f2bc1c;
        }

        /* Spinner Gradiente (Azul a Verde) */
        .spinner-gradient {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            margin: 30px auto;
            position: relative;
            /* Degradado cónico igual a la imagen */
            background: conic-gradient(#f2bc1c 50%, #1a4189 50%);
            /* Máscara para hacer el anillo */
            -webkit-mask: radial-gradient(farthest-side, transparent calc(100% - 5px), #fff 0);
            mask: radial-gradient(farthest-side, transparent calc(100% - 5px), #fff 0);
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
@stop

@section('content')
    <div id="pdf-loader-overlay">
        <div class="loader-modal">
            <div class="loader-close" id="btn-close-loader">&times;</div>
            <img width="220px" src="{{ $ruta_logo }}" alt="Logo">
            <div class="spinner-gradient"></div>
            <div class="loader-desc" id="pdf-loader-phase">Preparando cotización segura...</div>
            <div class="loader-subtext" id="pdf-loader-subtext">Validando datos de tu cotización</div>
            <div class="loader-steps" aria-hidden="true">
                <span class="loader-step-dot is-active" data-step="1"></span>
                <span class="loader-step-dot" data-step="2"></span>
                <span class="loader-step-dot" data-step="3"></span>
            </div>
        </div>
    </div>
    <div class="row-flex">
        <div class="cont-cotizacion">
            <div class="coti-container row">
                <div class="coti-body">
                    <div class="row">
                        <div class="col-md-8 col-xs-12">
                            <h2 class="blue-title"><b>COTIZACIÓN {{ $cotizacionesRedes->cod_cotizacion }}</b></h2>

                            <div class="row" style="font-size: 15px;">
                                <div class="col-md-6">
                                    <p><b>FECHA:</b> {{ $cotizacionesRedes->fecha_formato }}</p>
                                    <p><b>EN ATENCIÓN:</b> {{ $infoCliente->nombrecl ?? 'PUBLICO GENERAL' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <p><b>VENDEDOR:</b> {{ $vendedor->name ?? 'N/A' }}</p>
                                    <p><b>CONSTRUCTORA:</b> {{ $cotizacionesRedes->constructora ?? 'N/A' }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-xs-12 text-left res-center res-mt">
                            <img width="220px" src="{{ $ruta_logo }}" alt="Logo">
                            <p style="font-weight: bold; color: #666; margin-top: 5px;">50% mas ligero, misma resistencia.
                            </p>
                        </div>
                    </div>

                    <img src="{{ url('cotizaciones/img/Header-Cinta-de-Seguridad.png') }}" class="img-responsive"
                        style="width: 100%;">
                    <div class="row" style="margin: 0; margin-bottom:10px">
                        <div class="text-center">
                            @if (!empty($info_det_producto->banner))
                                <img src="{{ url('storage/productos/banners/' . $info_det_producto->banner) }}"
                                    alt="banner" class="cotizacion-banner">
                            @else
                                <img src="{{ url('cotizaciones/img/Banner-Andamios-Ligeros.png') }}"
                                    alt="Banner Andamios Ligeros" class="cotizacion-banner">
                            @endif
                        </div>
                    </div>


                    <div class="row">
                        <div class="col-md-12">
                            <div class="table-responsive table-responsive-coti">
                                <table class="table table-coti text-center">
                                    <thead>
                                        <tr>
                                            <td>CANTIDAD</td>
                                            <td>PRODUCTO</td>
                                            <td>DESCRIPCIÓN</td>
                                            <td>PRECIO UNITARIO</td>
                                            <td>TOTAL</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($DetalleCotizaciones as $result_det_coti)
                                            <tr>
                                                <td class="coti-td-cantidad" data-label="Cantidad">
                                                    <span class="coti-qty-pill">{{ $result_det_coti->cantidad }}</span>
                                                </td>
                                                <td class="coti-td-producto" data-label="Producto">
                                                    <div class="coti-prod-header">
                                                        <div class="coti-prod-info">
                                                            <span class="coti-mobile-label">Producto</span>
                                                            <b>{{ $result_det_coti->nombre_p }}</b>
                                                            @if ($result_det_coti->tipo_cobro == 'm2')
                                                                <br><small>{{ $result_det_coti->alto }} x
                                                                    {{ $result_det_coti->largo }}</small>
                                                            @endif
                                                        </div>
                                                        @if (!empty($result_det_coti->id_producto) && !empty($result_det_coti->imagen))
                                                            <a href="#{{ $result_det_coti->SKU }}"
                                                                class="coti-mobile-thumb"
                                                                title="Ver ficha técnica {{ $result_det_coti->SKU }}"
                                                                aria-label="Ver ficha técnica {{ $result_det_coti->SKU }}">
                                                                <img src="{{ url('storage/productos') }}/{{ $result_det_coti->id_producto }}/{{ $result_det_coti->imagen }}"
                                                                    alt="{{ $result_det_coti->nombre_p }}"
                                                                    onerror="this.parentElement.style.display='none';">
                                                            </a>
                                                        @endif
                                                    </div>
                                                </td>
                                                <td class="coti-td-descripcion" data-label="Ficha técnica">
                                                    <a href="#{{ $result_det_coti->SKU }}" class="coti-anexo-link">
                                                        <span>ANEXO {{ $result_det_coti->SKU }}</span>
                                                        <i class="fa fa-arrow-down" aria-hidden="true"></i>
                                                    </a>
                                                </td>
                                                <td class="coti-td-punit" data-label="Precio unitario">
                                                    ${{ number_format($result_det_coti->precio_unit, 2) }}
                                                </td>
                                                <td class="coti-td-total" data-label="Total">
                                                    <b>${{ number_format($result_det_coti->total_ind, 2) }}</b>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr class="coti-empty-tr">
                                                <td colspan="5">No existen productos en esta cotización.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <img src="{{ url('cotizaciones/img/Header-Cinta-de-Seguridad.png') }}" class="img-responsive"
                        style="width: 100%; border-radius: 0 16px 0 0">

                    <div class="row coti-pago-row" style="margin-top: 20px;">
                        <div class="col-md-7 col-xs-12">
                            <div class="coti-bbva-card-surface">
                                <div class="coti-bbva-card-head">
                                    <div class="coti-bbva-brand-owner">
                                        <img class="coti-bank-logo"
                                            src="{{ url('cotizaciones/img/logo-bbva.png') }}" alt="Logo BBVA">
                                        <span class="coti-bbva-head-divider" aria-hidden="true"></span>
                                        <div class="coti-bbva-owner-text">
                                            <span class="coti-bank-label">Titular</span>
                                            <span class="coti-bbva-owner-val">REDES ANTICAÍDAS S.A. DE C.V.</span>
                                        </div>
                                    </div>
                                    <span class="coti-bbva-chip-pill">BBVA México</span>
                                </div>

                                <div class="coti-bank-fields">
                                    <div class="coti-bank-row">
                                        <div class="coti-bank-field-text">
                                            <span class="coti-bank-label">Cuenta</span>
                                            <span class="coti-bank-val">012 059 1289</span>
                                        </div>
                                        <button type="button" class="coti-copy-btn" data-copy="0120591289"
                                            aria-label="Copiar número de cuenta">
                                            <i class="fa fa-clone" aria-hidden="true"></i>
                                            <span>Copiar</span>
                                        </button>
                                    </div>

                                    <div class="coti-bank-row">
                                        <div class="coti-bank-field-text">
                                            <span class="coti-bank-label">CLABE Interbancaria</span>
                                            <span class="coti-bank-val">012910001205912892</span>
                                        </div>
                                        <button type="button" class="coti-copy-btn"
                                            data-copy="012910001205912892"
                                            aria-label="Copiar CLABE interbancaria">
                                            <i class="fa fa-clone" aria-hidden="true"></i>
                                            <span>Copiar</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-5 col-xs-12 coti-pago-right-col">
                            <div class="row">
                                <div class="col-md-5 col-xs-12 text-right res-center">
                                    <img src="{{ url('cotizaciones/img/QR-Andamios.png') }}" alt="QR Andamios Ligeros"
                                        class="coti-qr">
                                </div>

                                @php
                                    $subtotal_coti = (float)$cotizacionesRedes->subtotal;
                                    $desc_coti = (float)($cotizacionesRedes->descuento_aplicado ?? 0);
                                    $envio_coti = (float)($cotizacionesRedes->envio ?? 0);
                                    $iva_coti = (float)($cotizacionesRedes->iva ?? 0);
                                    $prod_subtotal = max(0, $subtotal_coti - $envio_coti + $desc_coti);
                                    $total_coti = round($subtotal_coti + $iva_coti, 2);
                                @endphp
                                <div class="col-md-7 col-xs-12 tabla-total-container">
                                    <div class="tabla-total">
                                        <table class="table table-condensed" style="margin-bottom: 0;">
                                            <tr>
                                                <td>SUBTOTAL</td>
                                                <td class="text-right">${{ number_format($prod_subtotal, 2) }}</td>
                                            </tr>
                                            @if ($desc_coti > 0)
                                                <tr>
                                                    <td>DESCUENTO</td>
                                                    <td class="text-right">
                                                        -${{ number_format($desc_coti, 2) }}</td>
                                                </tr>
                                            @endif
                                            @if ($envio_coti > 0)
                                                <tr>
                                                    <td>ENVÍO</td>
                                                    <td class="text-right">${{ number_format($envio_coti, 2) }}</td>
                                                </tr>
                                            @endif
                                            <tr>
                                                <td>IVA</td>
                                                <td class="text-right">${{ number_format($iva_coti, 2) }}</td>
                                            </tr>
                                            <tr style="font-size: 1.2em; color: #1a4189;">
                                                <td><b>TOTAL</b></td>
                                                <td class="text-right"><b>${{ number_format($total_coti, 2) }}</b>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            @if ($cotizacionesRedes->status == 1)
                                <div class="coti-secure-pay-wrap">
                                    <a href="javascript:void(0)" class="coti-secure-pay-link" role="button"
                                        onclick="if (typeof abrirModalCotOpenpay === 'function') { abrirModalCotOpenpay(event); }">
                                        <i class="fa fa-lock" aria-hidden="true"></i>
                                        <span>Realizar pago con enlace seguro</span>
                                        <i class="fa fa-angle-right coti-secure-pay-arrow" aria-hidden="true"></i>
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>

                    @php
                        $html_condiciones_coti = !empty($cotizacionesRedes->configuracion)
                            ? $cotizacionesRedes->configuracion
                            : '<p>• Pago en una sola exhibición</p>'
                                . '<p>• Saldo para su liberación y/o envío</p>'
                                . '<p>• Tiempo de entrega a convenir</p>'
                                . '<p>• Precios vigentes para el mes en curso</p>'
                                . '<p>• Verifica cobertura</p>'
                                . '<p>• Aplican restricciones</p>';
                        $condiciones_lower = strtolower($html_condiciones_coti);
                        $num_parrafos_cond = substr_count($condiciones_lower, '</p>')
                            + substr_count($condiciones_lower, '<br>')
                            + substr_count($condiciones_lower, '<br/>')
                            + substr_count($condiciones_lower, '<br />')
                            + substr_count($condiciones_lower, '</li>');
                        if ($num_parrafos_cond >= 5) {
                            $clase_condiciones_cols = 'texto-columnas texto-columnas--3';
                        } elseif ($num_parrafos_cond >= 2) {
                            $clase_condiciones_cols = 'texto-columnas';
                        } else {
                            $clase_condiciones_cols = '';
                        }
                    @endphp
                    <div class="row coti-condiciones footer-content">
                        <div class="col-md-12 col-xs-12">
                            <h4 class="text-blue" style="padding: 5px 0;">CONDICIONES</h4>
                            <div class="coti-condiciones-body">
                                <div class="{{ $clase_condiciones_cols }}">
                                    {!! $html_condiciones_coti !!}
                                </div>
                            </div>
                        </div>
                        <img class="footer-img"
                            src="{{ url('cotizaciones/img/COTIZACION-Cinta-Seguridad-Hecho-En-Mexico.png') }}">
                    </div>

                </div>

            </div>

            @if (!empty($cotizacionesRedes->tipo_cotizacion) && $cotizacionesRedes->tipo_cotizacion == 'Renta')
                @include('app_redes.modulos.cotizador.ver_cotizacion.detalle_renta')
            @elseif ($cotizacionesRedes->giro_empresa == 'al')
                @include('app_redes.modulos.cotizador.ver_cotizacion.detalle_productos_al')
            @else
                @include('app_redes.modulos.cotizador.ver_cotizacion.detalle_productos')
            @endif
            {{-- Barra de Pago --}}
            @if ($cotizacionesRedes->status == 1)
                <div class="cont-pago">
                    @include('app_redes.modulos.cotizador.ver_cotizacion.barra_pago')
                </div>
            @endif
        </div>
    </div>

    @if ($tipo_vista == 'Cotizaciones')
        <div class="cont-btn-descarga">
            @if ($cotizacionesRedes->status == 1)
                @if ($cotizacionesRedes->giro_empresa == 'ra')
                    <a href="{{ url('pdf/redes-anticaidas') }}/{{ $cotizacionesRedes->ruta_encrypt }}" class="btn-pdf"><i
                            class="fa fa-file-pdf-o" aria-hidden="true"></i> Descargar PDF</a>
                @elseif($cotizacionesRedes->giro_empresa == 'rp')
                    <a href="{{ url('pdf/redes-anticaidas') }}/{{ $cotizacionesRedes->ruta_encrypt }}" class="btn-pdf"><i
                            class="fa fa-file-pdf-o" aria-hidden="true"></i> Descargar PDF</a>
                @elseif($cotizacionesRedes->giro_empresa == 'sg')
                    <a href="{{ url('pdf/redes-anticaidas') }}/{{ $cotizacionesRedes->ruta_encrypt }}"
                        class="btn-pdf"><i class="fa fa-file-pdf-o" aria-hidden="true"></i> Descargar PDF</a>
                @elseif($cotizacionesRedes->giro_empresa == 'al')
                    <a href="{{ url('pdf/redes-anticaidas') }}/{{ $cotizacionesRedes->ruta_encrypt }}"
                        class="btn-pdf"><i class="fa fa-file-pdf-o" aria-hidden="true"></i> Descargar PDF</a>
                @endif
            @endif
        </div>
    @endif

    @if ($cotizacionesRedes->status == 5)
        <style>
            a:focus,
            a:hover {
                text-decoration: none !important;
            }

            @-webkit-keyframes zcwmini2 {
                0% {
                    box-shadow: 0 0 8px 6px rgba(207, 8, 8, 0), 0 0 0 0 rgba(0, 0, 0, 0), 0 0 0 0 rgba(207, 8, 8, 0);
                }

                10% {
                    box-shadow: 0 0 8px 6px, 0 0 12px 10px rgba(0, 0, 0, 0), 0 0 12px 14px;
                }

                100% {
                    box-shadow: 0 0 8px 6px rgba(207, 8, 8, 0), 0 0 0 40px rgba(0, 0, 0, 0), 0 0 0 40px rgba(207, 8, 8, 0);
                }
            }

            .social-whats-footer {
                position: fixed;
                z-index: 8;
                left: 30px;
                bottom: 30px;
            }

            #whatsapp_widget {
                border: 2px #fff solid;
                border-radius: 50%;
                background-color: #00bc5c;
                padding: 7px;
                color: rgba(31, 173, 83, 0.3);
                box-shadow: 2px 2px 3px rgb(0 0 0 / 66%);
                -webkit-animation: zcwmini2 1.5s 0s ease-out infinite;
                -moz-animation: zcwmini2 1.5s 0s ease-out infinite;
                animation: zcwmini2 1.5s 0s ease-out infinite;
            }

            #whatsapp_widget img {
                margin-left: 2px;
                margin-top: -1px;
            }

            #icon_whatsapp_widget {
                width: 80%;
            }

            .social-whats-footer a {
                display: inline-block !important;
            }

            .text-whats {
                background: #f5791f;
                color: white;
                padding: 5px 10px;
                border-radius: 15px;
                border: 0 !important;
            }
        </style>
        <div class="social-whats-footer">
            <a href="https://api.whatsapp.com/send?phone=+529996461314&amp;text=Hola,%20me%20interesa%20actualizar%20los%20precios%20de%20mi%20cotización%20{{ $cotizacionesRedes->cod_cotizacion }}"
                id="whatsapp_widget" class="whatsapp_widget_big" style="width:43px; height:43px; " target="_blank">
                <img src="{{ url('web/img/icon_whatsApp.png') }}" alt="whatsapp icon" id="icon_whatsapp_widget">
            </a>
            <a href="https://api.whatsapp.com/send?phone=+529996461314&amp;text=Hola,%20me%20interesa%20actualizar%20los%20precios%20de%20mi%20cotización%20{{ $cotizacionesRedes->cod_cotizacion }}"
                target="_blank">
                <span class="text-whats">Solicitar nueva Cotización</span>
            </a>
        </div>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Copiar Cuenta y CLABE al portapapeles
            function fallbackCopy(text, cb) {
                var ta = document.createElement('textarea');
                ta.value = text;
                ta.setAttribute('readonly', '');
                ta.style.position = 'fixed';
                ta.style.opacity = '0';
                document.body.appendChild(ta);
                ta.select();
                try {
                    document.execCommand('copy');
                } catch (err) {}
                document.body.removeChild(ta);
                cb();
            }

            document.addEventListener('click', function(e) {
                var btn = e.target.closest ? e.target.closest('.coti-copy-btn') : null;
                if (!btn) return;
                var val = btn.getAttribute('data-copy') || '';
                if (!val || btn.classList.contains('copied')) return;

                function markCopied() {
                    var icon = btn.querySelector('i');
                    var label = btn.querySelector('span');
                    btn.classList.add('copied');
                    if (icon) icon.className = 'fa fa-check';
                    if (label) label.textContent = 'Copiado';
                    setTimeout(function() {
                        btn.classList.remove('copied');
                        if (icon) icon.className = 'fa fa-clone';
                        if (label) label.textContent = 'Copiar';
                    }, 1700);
                }

                if (navigator.clipboard && window.isSecureContext && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(val).then(markCopied).catch(function() {
                        fallbackCopy(val, markCopied);
                    });
                } else {
                    fallbackCopy(val, markCopied);
                }
            });

            const botonesPdf = document.querySelectorAll('.btn-pdf');
            const loader = document.getElementById('pdf-loader-overlay');
            const closeBtn = document.getElementById('btn-close-loader');
            const phaseEl = document.getElementById('pdf-loader-phase');
            const subtextEl = document.getElementById('pdf-loader-subtext');
            const stepDots = loader ? loader.querySelectorAll('.loader-step-dot') : [];
            let phaseTimers = [];

            const LOADER_PHASES = [
                {
                    step: 1,
                    title: 'Preparando cotización segura...',
                    sub: 'Validando datos de tu cotización'
                },
                {
                    step: 2,
                    title: 'Conectando con el servidor...',
                    sub: 'Generando tu documento PDF'
                },
                {
                    step: 3,
                    title: 'Descargando...',
                    sub: 'Guardando tu cotización en el dispositivo'
                }
            ];

            function clearPhaseTimers() {
                phaseTimers.forEach(function(timerId) {
                    clearTimeout(timerId);
                });
                phaseTimers = [];
            }

            function setLoaderPhase(phaseIndex) {
                const phase = LOADER_PHASES[phaseIndex] || LOADER_PHASES[0];
                if (phaseEl) phaseEl.textContent = phase.title;
                if (subtextEl) subtextEl.textContent = phase.sub;
                stepDots.forEach(function(dot, idx) {
                    const stepNum = idx + 1;
                    dot.classList.remove('is-active', 'is-done');
                    if (stepNum < phase.step) {
                        dot.classList.add('is-done');
                    } else if (stepNum === phase.step) {
                        dot.classList.add('is-active');
                    }
                });
            }

            // Función para ocultar loader
            function hideLoader() {
                clearPhaseTimers();
                if (loader) loader.style.display = 'none';
            }
            if (closeBtn) closeBtn.addEventListener('click', hideLoader);

            botonesPdf.forEach(function(btn) {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    clearPhaseTimers();
                    setLoaderPhase(0);
                    loader.style.display = 'flex'; // Mostrar loader

                    // Fase 2: Conectando con el servidor
                    phaseTimers.push(setTimeout(function() {
                        setLoaderPhase(1);
                    }, 350));

                    const url = this.getAttribute('href');
                    let downloadAbortedByUser = false;

                    fetch(url)
                        .then(response => {
                            if (response.status !== 200) throw new Error('Error en descarga');

                            // Fase 3: Descargando
                            clearPhaseTimers();
                            setLoaderPhase(2);

                            // INTELIGENCIA: Extraer el nombre real que envió el servidor
                            let filename = 'cotizacion.pdf'; // Nombre por defecto porsiaca
                            const disposition = response.headers.get('Content-Disposition');

                            if (disposition && disposition.indexOf('attachment') !== -1) {
                                // Regex para sacar lo que está entre comillas en filename="nombre.pdf"
                                var filenameRegex = /filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/;
                                var matches = filenameRegex.exec(disposition);
                                if (matches != null && matches[1]) {
                                    filename = matches[1].replace(/['"]/g, '');
                                }
                            }

                            return response.blob().then(blob => ({
                                blob,
                                filename
                            }));
                        })
                        .then(({
                            blob,
                            filename
                        }) => {
                            if (loader.style.display === 'none') {
                                downloadAbortedByUser = true;
                            }
                            if (downloadAbortedByUser) return;

                            // Crear descarga con el nombre obtenido
                            const downloadUrl = window.URL.createObjectURL(blob);
                            const link = document.createElement('a');
                            link.href = downloadUrl;
                            link.setAttribute('download',
                                filename); // Usamos el nombre del server
                            document.body.appendChild(link);
                            link.click();

                            // Limpiar y cerrar loader brevemente tras mostrar "Descargando..."
                            link.parentNode.removeChild(link);
                            window.URL.revokeObjectURL(downloadUrl);
                            phaseTimers.push(setTimeout(hideLoader, 250));
                        })
                        .catch(error => {
                            console.error(error);
                            hideLoader();
                            alert('Hubo un error al generar la cotización.');
                        });
                });
            });
        });
    </script>
@stop
