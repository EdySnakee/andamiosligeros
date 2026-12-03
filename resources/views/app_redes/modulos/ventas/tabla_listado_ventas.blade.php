<?php
use App\SeguimientoTrabajo;
use App\SeguimientoBitacora;
use App\DetalleCotizaciones;
$objDetCotizacion = new DetalleCotizaciones();
$mesesCortos = [
    '01' => 'Ene', '02' => 'Feb', '03' => 'Mar', '04' => 'Abr',
    '05' => 'May', '06' => 'Jun', '07' => 'Jul', '08' => 'Ago',
    '09' => 'Sep', '10' => 'Oct', '11' => 'Nov', '12' => 'Dic',
];
?>
@if (!$listado_ventas->isEmpty())
    @foreach ($listado_ventas as $result_vta)
        <?php
        $datosSeguimientoTrabajo = SeguimientoTrabajo::where('id_cotizacion', $result_vta->id_cotizacion)->first();
        $urlVenta = '';
        if ($result_vta->giro_empresa == 'ra') {
            $urlVenta = url('ventas/redes-anticaidas/') . '/' . $result_vta->ruta_encrypt;
        } elseif ($result_vta->giro_empresa == 'rp') {
            $urlVenta = url('ventas/redes-perimetrales/') . '/' . $result_vta->ruta_encrypt;
        } elseif ($result_vta->giro_empresa == 'sg') {
            $urlVenta = url('ventas/score-gol/') . '/' . $result_vta->ruta_encrypt;
        } elseif ($result_vta->giro_empresa == 'al') {
            $urlVenta = url('ventas/andamios-ligeros/') . '/' . $result_vta->ruta_encrypt;
        }

        $show_total_vta_item = round((float)$result_vta->subtotal + (float)$result_vta->iva, 2);

        // Fecha corta (ej. 24 Oct 2026) con fecha larga en tooltip
        $fechaCorta = $result_vta->fecha_venta_formato;
        if (!empty($result_vta->fecha_venta) && preg_match('/^(\d{4})-(\d{2})-(\d{2})/', $result_vta->fecha_venta, $fm)) {
            $fechaCorta = ltrim($fm[3], '0') . ' ' . ($mesesCortos[$fm[2]] ?? $fm[2]) . ' ' . $fm[1];
        }

        // Helper visual de badge para origen
        $getOrigenBadgeClass = function ($origenVal) {
            $u = strtoupper(trim((string)$origenVal));
            if ($u === 'MTY' || $u === 'MONTERREY') return 'badge-info';
            if ($u === 'CDMX') return 'badge-success';
            if ($u === 'GDL' || $u === 'GUADALAJARA') return 'badge-warning text-dark';
            if ($u === 'MID' || $u === 'MERIDA' || $u === 'MÉRIDA') return 'badge-primary badge-mid';
            return 'badge-secondary';
        };

        $tieneEnvioPaq1 = (!empty($result_vta->paqueteria)) || (!empty($result_vta->envio_paqueteria) && (float)$result_vta->envio_paqueteria != 0) || (!empty($result_vta->fecha_envio_paqueteria));
        $tieneEnvioPaq2 = (!empty($result_vta->paqueteria_2)) || (!empty($result_vta->envio_paqueteria_2) && (float)$result_vta->envio_paqueteria_2 != 0) || (!empty($result_vta->fecha_envio_paqueteria_2));
        $tieneRuta1 = !empty($result_vta->origen) || !empty($result_vta->destino);
        $tieneRuta2 = !empty($result_vta->origen_2) || !empty($result_vta->destino_2);
        $tieneSegundoEnvio = $tieneEnvioPaq2 || $tieneRuta2 || (!empty($result_vta->envio_2) && (float)$result_vta->envio_2 != 0);
        ?>
        <tr class="accordion-toggle info-venta">

            {{-- Botón desplegable de productos + logística --}}
            <td style="text-align: center; vertical-align: middle;">
                <button type="button" data-toggle="collapse" data-target="#collapseVta{{ $result_vta->id_venta }}"
                    class="btn btn-sm btn-outline-primary btn-toggle-det" aria-expanded="false"
                    aria-controls="collapseVta{{ $result_vta->id_venta }}"
                    style="width: 26px; height: 26px; padding: 0; line-height: 24px; border-radius: 50%; font-size: 0.82rem; font-weight: bold; border-color: #cbd5e1; color: #0948AF;"
                    title="Ver productos y detalle completo de envío">
                    <i class="fas fa-plus"></i>
                </button>
            </td>

            {{-- COD Venta con enlace directo --}}
            <td style="vertical-align: middle; white-space: nowrap;">
                @if (!empty($urlVenta))
                    <a target="_blank" href="{{ $urlVenta }}" class="font-weight-bold" style="color: #0948AF; font-size: 0.86rem;">
                        {{ $result_vta->cod_venta }} <i class="fas fa-external-link-alt ml-1" style="font-size: 0.7rem; opacity: 0.7;"></i>
                    </a>
                @else
                    <span class="font-weight-bold text-dark" style="font-size: 0.86rem;">{{ $result_vta->cod_venta }}</span>
                @endif
            </td>

            {{-- Cliente --}}
            <td style="text-align:left; vertical-align: middle; max-width: 175px;">
                <span class="font-weight-bold text-dark" style="font-size: 0.86rem; line-height: 1.25; display: inline-block;">{{ $result_vta->nombrecl }}</span>
            </td>

            {{-- Fecha corta con tooltip de fecha completa --}}
            <td style="vertical-align: middle; white-space: nowrap; font-size: 0.83rem; color: #495057;" title="{{ $result_vta->fecha_venta_formato }}">
                {{ $fechaCorta }}
            </td>

            {{-- Total + resumen compacto de Envío / IVA / Descuento --}}
            <td style="vertical-align: middle; white-space: nowrap;">
                <div class="font-weight-bold text-dark" style="font-size: 0.92rem;">
                    $ {{ number_format($show_total_vta_item, 2, '.', ',') }}
                </div>
                @if ((float)$result_vta->envio > 0 || (!empty($result_vta->envio_2) && (float)$result_vta->envio_2 > 0) || (float)$result_vta->iva > 0)
                    <div class="venta-submeta">
                        @if ((float)$result_vta->envio > 0)
                            <span>Env: ${{ number_format($result_vta->envio, 0, '.', ',') }}</span>
                        @endif
                        @if (!empty($result_vta->envio_2) && (float)$result_vta->envio_2 > 0)
                            <span class="text-info">2º: ${{ number_format($result_vta->envio_2, 0, '.', ',') }}</span>
                        @endif
                        @if ((float)$result_vta->iva > 0)
                            <span>IVA: ${{ number_format($result_vta->iva, 2, '.', ',') }}</span>
                        @endif
                    </div>
                @endif
                @if ((float)($result_vta->descuento_aplicado ?? 0) != 0)
                    <div class="mt-1">
                        <span class="badge badge-warning text-dark font-weight-bold" style="font-size: 0.68rem; padding: 2px 5px;" title="Descuento aplicado">
                            -$ {{ number_format($result_vta->descuento_aplicado, 2, '.', ',') }}
                        </span>
                    </div>
                @elseif ((float)($result_vta->porcentaje_descuento ?? 0) != 0)
                    <div class="mt-1">
                        <span class="badge badge-warning text-dark font-weight-bold" style="font-size: 0.68rem; padding: 2px 5px;" title="Con descuento">
                            -{{ $result_vta->porcentaje_descuento }}%
                        </span>
                    </div>
                @endif
            </td>

            {{-- Estatus Proyecto --}}
            <td style="vertical-align: middle; white-space: nowrap;">
                @if ($result_vta->status == 3)
                    <span class="badge badge-warning text-dark px-2 py-1 shadow-sm font-weight-bold" style="font-size: 0.76rem;">
                        Pendiente
                    </span>
                @elseif($result_vta->status == 2)
                    @if (!empty($datosSeguimientoTrabajo))
                        <?php
                        $datosSeguimientoBitacora = SeguimientoBitacora::where('id_seguimiento', $datosSeguimientoTrabajo->id_seguimiento)->get();
                        ?>
                        <span class="badge badge-success px-2 py-1 shadow-sm font-weight-bold" style="font-size: 0.76rem;">
                            <span class="badge badge-light text-dark mr-1" style="font-size: 0.68rem; border-radius: 50%; padding: 2px 5px;">{{ count($datosSeguimientoBitacora) }}</span>Iniciado
                        </span>
                    @else
                        <span class="badge badge-success px-2 py-1 shadow-sm font-weight-bold" style="font-size: 0.76rem;">
                            Iniciado
                        </span>
                    @endif
                @elseif($result_vta->status == 5)
                    <span class="badge badge-primary px-2 py-1 shadow-sm font-weight-bold" style="font-size: 0.76rem; background-color: #1a3a5c;">
                        Enviado
                    </span>
                @elseif($result_vta->status == 4)
                    <span class="badge badge-info px-2 py-1 shadow-sm font-weight-bold" style="font-size: 0.76rem;">
                        Terminado
                    </span>
                @else
                    <span class="badge badge-secondary px-2 py-1 shadow-sm font-weight-bold" style="font-size: 0.76rem;">
                        Inactivo
                    </span>
                @endif
            </td>

            {{-- Paquetería (Nombre + Costo Paquetería + Fecha Envío) --}}
            <td style="vertical-align: middle; max-width: 165px;">
                @if ($tieneEnvioPaq1)
                    <div class="font-weight-bold text-dark" style="font-size: 0.82rem; line-height: 1.25;">
                        {{ $result_vta->paqueteria ?: 'Sin paquetería' }}
                    </div>
                    @if ((!empty($result_vta->envio_paqueteria) && (float)$result_vta->envio_paqueteria != 0) || !empty($result_vta->fecha_envio_paqueteria))
                        <div class="venta-submeta">
                            @if (!empty($result_vta->envio_paqueteria) && (float)$result_vta->envio_paqueteria != 0)
                                <span>$ {{ number_format($result_vta->envio_paqueteria, 2, '.', ',') }}</span>
                            @endif
                            @if (!empty($result_vta->fecha_envio_paqueteria))
                                <span>{{ \Carbon\Carbon::parse($result_vta->fecha_envio_paqueteria)->format('d/m/y') }}</span>
                            @endif
                        </div>
                    @endif
                @endif

                @if ($tieneEnvioPaq2)
                    <div class="{{ $tieneEnvioPaq1 ? 'mt-1 pt-1 border-top' : '' }}" style="font-size: 0.75rem; color: #0e7490; line-height: 1.25;">
                        <span class="badge badge-info px-1" style="font-size: 0.62rem;">2º</span>
                        <span class="font-weight-bold">{{ $result_vta->paqueteria_2 ?: 'Paq.' }}</span>
                        @if ((!empty($result_vta->envio_paqueteria_2) && (float)$result_vta->envio_paqueteria_2 != 0) || !empty($result_vta->fecha_envio_paqueteria_2))
                            <div class="venta-submeta text-info">
                                @if (!empty($result_vta->envio_paqueteria_2) && (float)$result_vta->envio_paqueteria_2 != 0)
                                    <span>$ {{ number_format($result_vta->envio_paqueteria_2, 2, '.', ',') }}</span>
                                @endif
                                @if (!empty($result_vta->fecha_envio_paqueteria_2))
                                    <span>{{ \Carbon\Carbon::parse($result_vta->fecha_envio_paqueteria_2)->format('d/m/y') }}</span>
                                @endif
                            </div>
                        @endif
                    </div>
                @endif

                @if (!$tieneEnvioPaq1 && !$tieneEnvioPaq2)
                    <span class="text-muted">—</span>
                @endif
            </td>

            {{-- Ruta (Origen badge + Destino truncado a 2 líneas con popover y clic para copiar) --}}
            <td class="ruta-cell" style="vertical-align: middle; text-align: left;">
                @if ($tieneRuta1)
                    <div class="d-flex align-items-start {{ !empty($result_vta->destino) ? 'ruta-copy-item' : '' }}"
                        @if (!empty($result_vta->destino)) data-copy-ruta="{{ $result_vta->destino }}" title="Clic para copiar destino" @endif
                        style="gap: 6px;">
                        @if (!empty($result_vta->origen))
                            <span class="badge {{ $getOrigenBadgeClass($result_vta->origen) }} px-2 py-1 font-weight-bold flex-shrink-0" style="font-size: 0.7rem; margin-top: 1px;">
                                {{ $result_vta->origen }}
                            </span>
                        @endif
                        @if (!empty($result_vta->destino))
                            <div class="destino-clamp destino-popover"
                                data-toggle="popover"
                                data-trigger="hover"
                                data-placement="left"
                                title="Destino ({{ $result_vta->origen ?: 'Envío 1' }}) · Clic para copiar"
                                data-content="{{ $result_vta->destino }}">
                                {{ $result_vta->destino }}
                            </div>
                        @else
                            <span class="text-muted small">Sin destino</span>
                        @endif
                    </div>
                @endif

                @if ($tieneRuta2)
                    <div class="d-flex align-items-start {{ $tieneRuta1 ? 'mt-1 pt-1 border-top' : '' }} {{ !empty($result_vta->destino_2) ? 'ruta-copy-item' : '' }}"
                        @if (!empty($result_vta->destino_2)) data-copy-ruta="{{ $result_vta->destino_2 }}" title="Clic para copiar 2º destino" @endif
                        style="gap: 5px;">
                        <span class="badge badge-info px-1 flex-shrink-0" style="font-size: 0.62rem; margin-top: 2px;">2º</span>
                        @if (!empty($result_vta->origen_2))
                            <span class="badge {{ $getOrigenBadgeClass($result_vta->origen_2) }} px-1 py-1 font-weight-bold flex-shrink-0" style="font-size: 0.66rem;">
                                {{ $result_vta->origen_2 }}
                            </span>
                        @endif
                        @if (!empty($result_vta->destino_2))
                            <div class="destino-clamp destino-clamp-1 destino-popover text-info"
                                data-toggle="popover"
                                data-trigger="hover"
                                data-placement="left"
                                title="2º Destino ({{ $result_vta->origen_2 ?: 'Envío 2' }}) · Clic para copiar"
                                data-content="{{ $result_vta->destino_2 }}">
                                {{ $result_vta->destino_2 }}
                            </div>
                        @endif
                    </div>
                @endif

                @if (!$tieneRuta1 && !$tieneRuta2)
                    <span class="text-muted">—</span>
                @endif
            </td>

            {{-- Vendió --}}
            <td style="vertical-align: middle; font-size: 0.83rem; color: #555; white-space: nowrap;">
                {{ !empty($result_vta->name) ? $result_vta->name : $result_vta->id_usuario_genera }}
            </td>

            {{-- URL venta (oculta, enlace directo en COD Venta) --}}
            <td style="display: none;">
                @if (!empty($urlVenta))
                    <a target="_blank" href="{{ $urlVenta }}">../{{ $result_vta->cod_venta }}</a>
                @endif
            </td>

            {{-- Acción --}}
            <td style="vertical-align: middle; white-space: nowrap;">
                <div class="btn-group">
                    <a href="#" class="btn btn-primary btn-sm dropdown-toggle font-weight-bold"
                        style="background-color: #0948AF; border-color: #0948AF; border-radius: 6px; padding: 4px 10px; font-size: 0.8rem;"
                        data-toggle="dropdown" aria-expanded="false">Acción <span class="caret"></span></a>
                    <ul class="dropdown-menu dropdown-menu-right shadow border-0" id="prospecto-menu" style="border-radius: 8px; padding: 6px; min-width: 195px;">

                        @if ($result_vta->status == 3)
                            <li>
                                <a class="btn btn-light col-md-12 btn-dropdown-fix text-dark"
                                    href="{{ url('sb-admin/seguimineto') }}/{{ $result_vta->id_cotizacion }}">
                                    <i class="fas fa-play-circle mr-1 text-primary"></i> Iniciar seguimiento
                                </a>
                            </li>
                        @elseif($result_vta->status == 2)
                            <li>
                                <a class="btn btn-light col-md-12 btn-dropdown-fix text-dark"
                                    href="{{ url('sb-admin/seguimineto') }}/{{ $result_vta->id_cotizacion }}">
                                    <i class="fas fa-tasks mr-1 text-primary"></i> Ver seguimiento
                                </a>
                            </li>
                            {{-- Finalizar Proyecto ahora solo disponible desde status 5 (Enviado) --}}
                        @elseif($result_vta->status == 5)
                            <li>
                                <a class="btn btn-light col-md-12 btn-dropdown-fix text-dark"
                                    href="{{ url('sb-admin/seguimineto') }}/{{ $result_vta->id_cotizacion }}">
                                    <i class="fas fa-tasks mr-1 text-primary"></i> Ver seguimiento
                                </a>
                            </li>
                            <li>
                                <a class="btn btn-success col-md-12 btn-dropdown-fix"
                                    data-id-vta="{{ $result_vta->id_venta }}"
                                    data-cod-venta="{{ $result_vta->cod_venta }}" id="open_finaliza_venta"
                                    href="#">
                                    <i class="fas fa-check-circle mr-1"></i> Finalizar Proyecto
                                </a>
                            </li>
                        @elseif($result_vta->status == 4)
                            <li>
                                <a class="btn btn-light col-md-12 btn-dropdown-fix text-dark"
                                    href="{{ url('sb-admin/seguimineto') }}/{{ $result_vta->id_cotizacion }}">
                                    <i class="fas fa-tasks mr-1 text-primary"></i> Ver seguimiento
                                </a>
                            </li>
                        @endif

                        {{-- Logística y Envíos Unificado --}}
                        <li>
                            <a href="javascript:void(0)" class="btn btn-primary col-md-12 btn-dropdown-fix open-modal-logistica"
                                style="background-color: #0948AF; border-color: #0948AF; color:#fff !important;"
                                data-id-vent="{{ $result_vta->id_venta }}"
                                data-cod-venta="{{ $result_vta->cod_venta }}"
                                data-cliente="{{ $result_vta->nombrecl }}"
                                data-envio="{{ $result_vta->envio ?? 0 }}"
                                data-envio-paqueteria="{{ $result_vta->envio_paqueteria ?? '' }}"
                                data-paqueteria="{{ $result_vta->paqueteria ?? '' }}"
                                data-fecha-envio="{{ $result_vta->fecha_envio_paqueteria ?? '' }}"
                                data-origen="{{ $result_vta->origen ?? '' }}"
                                data-destino="{{ $result_vta->destino ?? '' }}"
                                data-envio-2="{{ $result_vta->envio_2 ?? '' }}"
                                data-origen-2="{{ $result_vta->origen_2 ?? '' }}"
                                data-destino-2="{{ $result_vta->destino_2 ?? '' }}"
                                data-envio-paqueteria-2="{{ $result_vta->envio_paqueteria_2 ?? '' }}"
                                data-paqueteria-2="{{ $result_vta->paqueteria_2 ?? '' }}"
                                data-fecha-envio-2="{{ $result_vta->fecha_envio_paqueteria_2 ?? '' }}">
                                <i class="fas fa-truck mr-1"></i> Gestionar Envío
                            </a>
                        </li>

                        {{-- Formatos internos --}}
                        <li>
                            <a class="btn col-md-12 btn-dropdown-fix"
                                style="background-color: #1a4189; border-color: #1a4189; color: #fff !important;"
                                href="{{ route('app_formatos_entrega', $result_vta->id_cotizacion) }}">
                                <i class="fas fa-truck mr-1"></i> Formato de Entrega
                            </a>
                        </li>
                        <li>
                            <a class="btn col-md-12 btn-dropdown-fix"
                                style="background-color: #0f766e; border-color: #0f766e; color: #fff !important;"
                                href="{{ route('app_formatos_cambio', $result_vta->id_cotizacion) }}">
                                <i class="fas fa-exchange-alt mr-1"></i> Formato de Cambio
                            </a>
                        </li>

                        @if ($result_vta->status == 2 or $result_vta->status == 3 or $result_vta->status == 4 or $result_vta->status == 5)
                            <li>
                                @if ($result_vta->giro_empresa == 'ra')
                                    <a class="btn btn-info col-md-12 btn-dropdown-fix" target="_blank"
                                        href="{{ url('pdfv/redes-anticaidas/') }}/{{ $result_vta->ruta_encrypt }}">
                                        <i class="fas fa-file-pdf mr-1"></i> Descargar PDF</a>
                                @elseif($result_vta->giro_empresa == 'rp')
                                    <a class="btn btn-info col-md-12 btn-dropdown-fix" target="_blank"
                                        href="{{ url('pdfv/redes-perimetrales/') }}/{{ $result_vta->ruta_encrypt }}">
                                        <i class="fas fa-file-pdf mr-1"></i> Descargar PDF</a>
                                @elseif($result_vta->giro_empresa == 'sg')
                                    <a class="btn btn-info col-md-12 btn-dropdown-fix" target="_blank"
                                        href="{{ url('pdfv/score-gol/') }}/{{ $result_vta->ruta_encrypt }}">
                                        <i class="fas fa-file-pdf mr-1"></i> Descargar PDF</a>
                                @elseif($result_vta->giro_empresa == 'al')
                                    <a class="btn btn-info col-md-12 btn-dropdown-fix" target="_blank"
                                        href="{{ url('pdfv/andamios-ligeros/') }}/{{ $result_vta->ruta_encrypt }}">
                                        <i class="fas fa-file-pdf mr-1"></i> Descargar PDF</a>
                                @endif
                            </li>
                        @else
                            <li>
                                <input type="submit" name="confirm_activa_cliente" id="confirm_activa_cliente"
                                    data-id-coti="{{ $result_vta->id_cotizacion }}" value="Activar"
                                    class="btn btn-success col-md-12 btn-dropdown-fix">
                            </li>
                            <li class="divider">
                                <hr class="my-1">
                            </li>
                            <li>
                                <input type="submit" name="confirm_elimina_cliente" id="confirm_elimina_cliente"
                                    data-id-coti="{{ $result_vta->id_cotizacion }}" value="Eliminar"
                                    class="btn btn-danger col-md-12 btn-dropdown-fix">
                            </li>
                        @endif
                    </ul>
                </div>
            </td>
        </tr>

        {{-- FILA DESPLEGABLE: DESGLOSE DE PRODUCTOS + DETALLE COMPLETO DE LOGÍSTICA --}}
        <tr class="info-det-vta">
            <td></td>
            <td colspan="9">
                <div class="collapse" id="collapseVta{{ $result_vta->id_venta }}">
                    <div class="p-3 my-2 bg-white rounded border shadow-sm">
                        <div class="row text-left">
                            {{-- Productos / Desglose financiero --}}
                            <div class="col-lg-7 mb-3 mb-lg-0">
                                <h6 class="font-weight-bold text-primary mb-2" style="font-size: 0.85rem;">
                                    <i class="fas fa-boxes mr-1"></i> Desglose de Productos / Servicios
                                </h6>
                                <table class="table table-sm table-bordered mb-0" width="100%" cellspacing="0">
                                    <thead class="bg-light text-secondary font-weight-bold" style="font-size: 0.76rem;">
                                        <tr>
                                            <th class="text-center" width="10%">CANT.</th>
                                            <th class="text-left" width="46%">PRODUCTO</th>
                                            <th class="text-right" width="21%">P. UNITARIO</th>
                                            <th class="text-right" width="23%">SUBTOTAL</th>
                                        </tr>
                                    </thead>
                                    <tbody style="font-size: 0.83rem;">
                                        @php
                                            $det_coti = $objDetCotizacion
                                                ->where('id_cotizacion', $result_vta->id_cotizacion)
                                                ->get();
                                        @endphp
                                        @if (!$det_coti->isEmpty())
                                            @foreach ($det_coti as $item_det_serv)
                                                <tr class="fila-det-servicio">
                                                    <td class="text-center font-weight-bold">{{ $item_det_serv->cantidad }}</td>
                                                    <td class="text-left">{{ $item_det_serv->nombre_producto }}</td>
                                                    <td class="text-right">$ {{ number_format($item_det_serv->precio_unit, 2, '.', ',') }}</td>
                                                    <td class="text-right font-weight-bold">$ {{ number_format($item_det_serv->total_ind, 2, '.', ',') }}</td>
                                                </tr>
                                            @endforeach
                                        @endif

                                        @php
                                            $envio_total_vta = (float)($result_vta->envio ?? 0) + (float)($result_vta->envio_2 ?? 0);
                                            $prod_sub_accordion = max(0, (float)$result_vta->subtotal - $envio_total_vta + (float)($result_vta->descuento_aplicado ?? 0));
                                        @endphp
                                        @if ($prod_sub_accordion != 0)
                                            <tr>
                                                <td colspan="3" class="text-right font-weight-bold text-muted">Subtotal</td>
                                                <td class="text-right font-weight-bold">$ {{ number_format($prod_sub_accordion, 2, '.', ',') }}</td>
                                            </tr>
                                        @endif

                                        @if ((float)($result_vta->descuento_aplicado ?? 0) != 0)
                                            <tr>
                                                <td colspan="3" class="text-right font-weight-bold text-muted">Descuento</td>
                                                <td class="text-right text-danger font-weight-bold">- $ {{ number_format($result_vta->descuento_aplicado, 2, '.', ',') }}</td>
                                            </tr>
                                        @endif

                                        @if ((float)($result_vta->envio ?? 0) != 0)
                                            <tr>
                                                <td colspan="3" class="text-right font-weight-bold text-muted">Envío</td>
                                                <td class="text-right font-weight-bold">$ {{ number_format($result_vta->envio, 2, '.', ',') }}</td>
                                            </tr>
                                        @endif

                                        @if (!empty($result_vta->envio_2) && (float)$result_vta->envio_2 != 0)
                                            <tr>
                                                <td colspan="3" class="text-right font-weight-bold text-muted">Envío 2</td>
                                                <td class="text-right font-weight-bold">$ {{ number_format($result_vta->envio_2, 2, '.', ',') }}</td>
                                            </tr>
                                        @endif

                                        @if ((float)($result_vta->iva ?? 0) != 0)
                                            <tr>
                                                <td colspan="3" class="text-right font-weight-bold text-muted">IVA</td>
                                                <td class="text-right font-weight-bold">$ {{ number_format($result_vta->iva, 2, '.', ',') }}</td>
                                            </tr>
                                        @endif

                                        @if ($show_total_vta_item != 0)
                                            <tr class="table-primary">
                                                <td colspan="3" class="text-right font-weight-bold" style="color: #0948AF;">TOTAL</td>
                                                <td class="text-right font-weight-bold" style="color: #0948AF; font-size: 0.92rem;">
                                                    $ {{ number_format($show_total_vta_item, 2, '.', ',') }}
                                                </td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>

                            {{-- Detalle completo de Logística y Envíos --}}
                            <div class="col-lg-5">
                                <div class="p-3 bg-light rounded border h-100">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <h6 class="font-weight-bold text-primary m-0" style="font-size: 0.85rem;">
                                            <i class="fas fa-truck mr-1"></i> Logística y Envío
                                        </h6>
                                        <button type="button" class="btn btn-outline-primary btn-sm py-0 px-2 open-modal-logistica"
                                            style="font-size: 0.74rem; border-radius: 5px;"
                                            data-id-vent="{{ $result_vta->id_venta }}"
                                            data-cod-venta="{{ $result_vta->cod_venta }}"
                                            data-cliente="{{ $result_vta->nombrecl }}"
                                            data-envio="{{ $result_vta->envio ?? 0 }}"
                                            data-envio-paqueteria="{{ $result_vta->envio_paqueteria ?? '' }}"
                                            data-paqueteria="{{ $result_vta->paqueteria ?? '' }}"
                                            data-fecha-envio="{{ $result_vta->fecha_envio_paqueteria ?? '' }}"
                                            data-origen="{{ $result_vta->origen ?? '' }}"
                                            data-destino="{{ $result_vta->destino ?? '' }}"
                                            data-envio-2="{{ $result_vta->envio_2 ?? '' }}"
                                            data-origen-2="{{ $result_vta->origen_2 ?? '' }}"
                                            data-destino-2="{{ $result_vta->destino_2 ?? '' }}"
                                            data-envio-paqueteria-2="{{ $result_vta->envio_paqueteria_2 ?? '' }}"
                                            data-paqueteria-2="{{ $result_vta->paqueteria_2 ?? '' }}"
                                            data-fecha-envio-2="{{ $result_vta->fecha_envio_paqueteria_2 ?? '' }}">
                                            <i class="fas fa-edit mr-1"></i> Gestionar
                                        </button>
                                    </div>

                                    {{-- 1er Envío --}}
                                    <div class="bg-white rounded border p-2 {{ $tieneSegundoEnvio ? 'mb-2' : '' }}" style="font-size: 0.81rem;">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="font-weight-bold text-dark">
                                                <i class="fas fa-box text-primary mr-1"></i> 1º Envío
                                            </span>
                                            @if (!empty($result_vta->fecha_envio_paqueteria))
                                                <span class="badge badge-light border text-secondary" style="font-size: 0.72rem;">
                                                    <i class="far fa-calendar-alt mr-1"></i>{{ \Carbon\Carbon::parse($result_vta->fecha_envio_paqueteria)->format('d/m/Y') }}
                                                </span>
                                            @endif
                                        </div>
                                        <div class="row no-gutters text-muted mb-1" style="font-size: 0.78rem;">
                                            <div class="col-6 mb-1"><strong>Paquetería:</strong> <span class="text-dark">{{ $result_vta->paqueteria ?: '—' }}</span></div>
                                            <div class="col-6 mb-1"><strong>Costo paq.:</strong> <span class="text-dark">{{ (!empty($result_vta->envio_paqueteria) && (float)$result_vta->envio_paqueteria != 0) ? '$ ' . number_format($result_vta->envio_paqueteria, 2, '.', ',') : '—' }}</span></div>
                                            <div class="col-6"><strong>Envío cliente:</strong> <span class="text-dark">$ {{ number_format((float)$result_vta->envio, 2, '.', ',') }}</span></div>
                                            <div class="col-6"><strong>Origen:</strong> <span class="text-dark">{{ $result_vta->origen ?: '—' }}</span></div>
                                        </div>
                                        <div class="border-top pt-1 mt-1">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <strong class="text-muted" style="font-size: 0.74rem;">Destino completo:</strong>
                                                @if (!empty($result_vta->destino))
                                                    <button type="button" class="btn btn-link btn-sm p-0 btn-copiar-texto" data-texto="{{ $result_vta->destino }}" style="font-size: 0.72rem;">
                                                        <i class="far fa-copy mr-1"></i>Copiar
                                                    </button>
                                                @endif
                                            </div>
                                            <div class="text-dark" style="font-size: 0.8rem; line-height: 1.35; white-space: pre-line;">{{ $result_vta->destino ?: '—' }}</div>
                                        </div>
                                    </div>

                                    {{-- 2do Envío (si existe) --}}
                                    @if ($tieneSegundoEnvio)
                                        <div class="bg-white rounded border p-2" style="font-size: 0.81rem; border-left: 3px solid #17a2b8 !important;">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <span class="font-weight-bold text-info">
                                                    <span class="badge badge-info mr-1">2º</span> Segundo Envío
                                                </span>
                                                @if (!empty($result_vta->fecha_envio_paqueteria_2))
                                                    <span class="badge badge-light border text-secondary" style="font-size: 0.72rem;">
                                                        <i class="far fa-calendar-alt mr-1"></i>{{ \Carbon\Carbon::parse($result_vta->fecha_envio_paqueteria_2)->format('d/m/Y') }}
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="row no-gutters text-muted mb-1" style="font-size: 0.78rem;">
                                                <div class="col-6 mb-1"><strong>Paquetería:</strong> <span class="text-dark">{{ $result_vta->paqueteria_2 ?: '—' }}</span></div>
                                                <div class="col-6 mb-1"><strong>Costo paq.:</strong> <span class="text-dark">{{ (!empty($result_vta->envio_paqueteria_2) && (float)$result_vta->envio_paqueteria_2 != 0) ? '$ ' . number_format($result_vta->envio_paqueteria_2, 2, '.', ',') : '—' }}</span></div>
                                                <div class="col-6"><strong>Envío cliente:</strong> <span class="text-dark">{{ (!empty($result_vta->envio_2) && (float)$result_vta->envio_2 != 0) ? '$ ' . number_format($result_vta->envio_2, 2, '.', ',') : '—' }}</span></div>
                                                <div class="col-6"><strong>Origen:</strong> <span class="text-dark">{{ $result_vta->origen_2 ?: '—' }}</span></div>
                                            </div>
                                            <div class="border-top pt-1 mt-1">
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <strong class="text-muted" style="font-size: 0.74rem;">Destino 2 completo:</strong>
                                                    @if (!empty($result_vta->destino_2))
                                                        <button type="button" class="btn btn-link btn-sm p-0 btn-copiar-texto" data-texto="{{ $result_vta->destino_2 }}" style="font-size: 0.72rem;">
                                                            <i class="far fa-copy mr-1"></i>Copiar
                                                        </button>
                                                    @endif
                                                </div>
                                                <div class="text-dark" style="font-size: 0.8rem; line-height: 1.35; white-space: pre-line;">{{ $result_vta->destino_2 ?: '—' }}</div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </td>
        </tr>
    @endforeach
@else
    <tr>
        <td colspan="10" class="text-center py-5">
            <div class="text-muted">
                <i class="fas fa-search fa-3x mb-3" style="opacity: 0.3;"></i>
                <h5 class="font-weight-bold">No se encontraron ventas</h5>
                <p class="small mb-0">Intenta ajustando los términos de búsqueda o los filtros aplicados.</p>
            </div>
        </td>
    </tr>
@endif
<tr>
    <td colspan="4" class="text-left py-3 pl-3">
        Total de ventas: <span id="hidden-ventas-total" class="font-weight-bold text-dark" style="display:inline;">{{ $listado_ventas->total() }}</span>
    </td>
    <td colspan="6" class="text-right py-3 pr-3">{!! $listado_ventas->links() !!}</td>
</tr>
