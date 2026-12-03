@extends('layouts.app_redes')
@section('css')
<style>
    ul.pagination {
        padding: 0 !important;
        margin: 0 !important;
    }

    .info-det-vta > td {
        padding: 0 !important;
        border: 0 !important;
    }

    .btn-success {
        color: #fff !important;
        background-color: #1cc88a !important;
        border-color: #1cc88a !important;
    }

    .btn-info {
        color: #fff !important;
        background-color: #36b9cc !important;
        border-color: #36b9cc !important;
    }

    .info-venta {
        transition: background-color 0.15s ease-in-out;
    }

    .info-venta:hover {
        background-color: #f1f5f9 !important;
    }

    .table td,
    .table th {
        padding: 0.5rem 0.4rem;
        vertical-align: middle;
    }

    .ruta-cell {
        max-width: 220px;
        min-width: 165px;
    }

    .ruta-copy-item {
        cursor: pointer;
        border-radius: 6px;
        padding: 3px 5px;
        margin: -3px -5px;
        transition: background-color 0.15s ease;
    }

    .ruta-copy-item:hover {
        background-color: #eef4fc;
    }

    .ruta-copy-item.ruta-copied {
        background-color: #dcfce7;
    }

    .ruta-copied-toast {
        position: fixed;
        bottom: 22px;
        right: 22px;
        z-index: 9999;
        background: #0f172a;
        color: #ffffff;
        padding: 9px 15px;
        border-radius: 8px;
        font-size: 0.84rem;
        font-weight: 600;
        box-shadow: 0 8px 22px rgba(15, 23, 42, 0.25);
        display: flex;
        align-items: center;
        gap: 8px;
        opacity: 0;
        transform: translateY(8px);
        transition: opacity 0.18s ease, transform 0.18s ease;
        pointer-events: none;
    }

    .ruta-copied-toast.show {
        opacity: 1;
        transform: translateY(0);
    }

    .destino-clamp {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        font-size: 0.78rem;
        line-height: 1.3;
        color: #475569;
        cursor: pointer;
        word-break: break-word;
    }

    .destino-clamp-1 {
        -webkit-line-clamp: 1;
    }

    .venta-submeta {
        font-size: 0.72rem;
        color: #64748b;
        line-height: 1.3;
        margin-top: 2px;
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 4px 6px;
    }

    .badge-mid {
        background-color: #0948AF !important;
    }

    .popover {
        max-width: 340px;
        font-size: 0.82rem;
        box-shadow: 0 4px 14px rgba(0,0,0,0.12);
        border-color: #e2e8f0;
    }

    .popover-header {
        font-size: 0.78rem;
        font-weight: 700;
        color: #0948AF;
        background-color: #f8fafc;
    }

    /* Botón desplegable circular de productos */
    .btn-toggle-det {
        transition: all 0.2s ease-in-out;
        box-shadow: 0 1px 2px rgba(0,0,0,0.06);
    }

    .btn-toggle-det:hover,
    .btn-toggle-det.active {
        background-color: #0948AF !important;
        color: #fff !important;
        border-color: #0948AF !important;
        transform: scale(1.08);
    }

    /* DateRangePicker personalización */
    .daterangepicker .ranges li.active {
        background-color: #0948AF !important;
    }
    .daterangepicker td.active, .daterangepicker td.active:hover {
        background-color: #0948AF !important;
    }
    .daterangepicker .applyBtn {
        background-color: #0948AF !important;
        border-color: #0948AF !important;
    }

    /* Dropdown menú mejoras */
    .btn-dropdown-fix {
        text-align: left;
        padding: 6px 14px;
        font-size: 0.82rem;
        border-radius: 4px;
        margin-bottom: 2px;
    }
</style>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
@stop
@section('content')
    @include('app_redes.modulos.ventas.contenido_listado_ventas')
    @include('app_redes.modulos.ventas.modal_logistica')
@stop

@section('js')
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <script>
        /* Utilidad debounce */
        function debounce(func, wait) {
            var timeout;
            return function() {
                var context = this, args = arguments;
                clearTimeout(timeout);
                timeout = setTimeout(function() {
                    func.apply(context, args);
                }, wait);
            };
        }

        /* Trabajando con paginado vía hash */
        $(window).on('hashchange', function() {
            if (window.location.hash) {
                var page = window.location.hash.replace('#', '');
                if (page == Number.NaN || page <= 0) {
                    return false;
                } else {
                    getTablaVentas(page);
                }
            }
        });

        /* Inicializar popovers de direcciones */
        function initVentasPopovers() {
            $('.popover').remove();
            $('.destino-popover').popover({
                container: 'body',
                trigger: 'hover',
                placement: 'left'
            });
        }

        /* Copiar texto al portapapeles (con fallback para HTTP) */
        function copiarAlPortapapeles(texto) {
            if (navigator.clipboard && window.isSecureContext) {
                return navigator.clipboard.writeText(texto);
            }
            return new Promise(function(resolve, reject) {
                var textarea = document.createElement('textarea');
                textarea.value = texto;
                textarea.style.position = 'fixed';
                textarea.style.opacity = '0';
                document.body.appendChild(textarea);
                textarea.focus();
                textarea.select();
                try {
                    document.execCommand('copy');
                    resolve();
                } catch (err) {
                    reject(err);
                } finally {
                    document.body.removeChild(textarea);
                }
            });
        }

        /* Mostrar aviso sutil de copiado */
        var rutaToastTimer = null;
        function mostrarToastCopiado(mensaje) {
            var $toast = $('#ruta-copied-toast');
            if (!$toast.length) {
                $toast = $('<div id="ruta-copied-toast" class="ruta-copied-toast"><i class="fas fa-check-circle text-success"></i><span></span></div>');
                $('body').append($toast);
            }
            $toast.find('span').text(mensaje || 'Destino copiado al portapapeles');
            $toast.addClass('show');
            clearTimeout(rutaToastTimer);
            rutaToastTimer = setTimeout(function() {
                $toast.removeClass('show');
            }, 1800);
        }

        $(document).ready(function() {
            initVentasPopovers();

            // Copiar ruta / destino automáticamente al darle clic en la columna Ruta
            $(document).on('click', '.ruta-copy-item', function(e) {
                e.preventDefault();
                var $item = $(this);
                var texto = $item.attr('data-copy-ruta') || '';
                if (!texto) return;

                copiarAlPortapapeles(texto).then(function() {
                    $item.addClass('ruta-copied');
                    var $visibleHeader = $('.popover:visible .popover-header');
                    if ($visibleHeader.length) {
                        if (!$visibleHeader.data('orig-title')) {
                            $visibleHeader.data('orig-title', $visibleHeader.text());
                        }
                        $visibleHeader.html('<i class="fas fa-check text-success mr-1"></i>¡Copiado al portapapeles!');
                    }
                    mostrarToastCopiado('Destino copiado al portapapeles');
                    setTimeout(function() {
                        $item.removeClass('ruta-copied');
                        if ($visibleHeader.length && $visibleHeader.data('orig-title')) {
                            $visibleHeader.text($visibleHeader.data('orig-title'));
                        }
                    }, 1500);
                });
            });

            // Copiar dirección completa desde el detalle desplegable
            $(document).on('click', '.btn-copiar-texto', function(e) {
                e.preventDefault();
                var btn = $(this);
                var texto = btn.attr('data-texto') || '';
                if (!texto) return;
                copiarAlPortapapeles(texto).then(function() {
                    var originalHtml = '<i class="far fa-copy mr-1"></i>Copiar';
                    btn.html('<i class="fas fa-check text-success mr-1"></i>Copiado');
                    setTimeout(function() {
                        btn.html(originalHtml);
                    }, 1800);
                });
            });

            // Inicialización de DateRangePicker único
            $('#filtro_rango_fechas').daterangepicker({
                autoUpdateInput: false,
                opens: 'left',
                maxDate: moment(),
                ranges: {
                    'Hoy': [moment(), moment()],
                    'Ayer': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                    'Últimos 7 días': [moment().subtract(6, 'days'), moment()],
                    'Últimos 30 días': [moment().subtract(29, 'days'), moment()],
                    'Este mes': [moment().startOf('month'), moment()],
                    'Mes anterior': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
                },
                locale: {
                    format: 'YYYY-MM-DD',
                    separator: ' al ',
                    applyLabel: 'Aplicar',
                    cancelLabel: 'Limpiar',
                    fromLabel: 'Desde',
                    toLabel: 'Hasta',
                    customRangeLabel: 'Personalizado',
                    daysOfWeek: ['Do', 'Lu', 'Ma', 'Mi', 'Ju', 'Vi', 'Sa'],
                    monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
                    firstDay: 1
                }
            });

            // Aplicar rango de fechas seleccionado
            $('#filtro_rango_fechas').on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('YYYY-MM-DD') + ' al ' + picker.endDate.format('YYYY-MM-DD'));
                $('#filtrar_busqueda_fecha_inicio').val(picker.startDate.format('YYYY-MM-DD'));
                $('#filtrar_busqueda_fecha_final').val(picker.endDate.format('YYYY-MM-DD'));
                getTablaVentas(1);
            });

            // Limpiar rango de fechas
            $('#filtro_rango_fechas').on('cancel.daterangepicker', function(ev, picker) {
                $(this).val('');
                $('#filtrar_busqueda_fecha_inicio').val('');
                $('#filtrar_busqueda_fecha_final').val('');
                getTablaVentas(1);
            });

            // Click en icono de calendario para abrir picker
            $(document).on('click', '#btn-icono-calendario', function() {
                $('#filtro_rango_fechas').trigger('click');
            });

            // Paginación click
            $(document).on('click', '.pagination a', function(e) {
                e.preventDefault();
                var href = $(this).attr('href');
                if (href && href.indexOf('page=') !== -1) {
                    getTablaVentas(href.split('page=')[1]);
                }
            });

            // Botón Limpiar Filtros
            $(document).on('click', '#btn-limpiar-filtros', function(e) {
                e.preventDefault();
                $('#filtrar_busqueda').val('');
                $('#filtrar_busqueda_venta').val('');
                $('#filtrar_busqueda_usuario').val('');
                $('#estatus_venta').val('');
                $('#giro_empresa').val('');
                $('#filtro_rango_fechas').val('');
                $('#filtrar_busqueda_fecha_inicio').val('');
                $('#filtrar_busqueda_fecha_final').val('');
                $('#change-page-size').val('10');
                $('#filtrar-total').attr('uso', 'false').attr('orden', 'asc').html('Total <i class="fas fa-sort ml-1" style="opacity: 0.65;"></i>');
                getTablaVentas(1);
            });

            // Indicador de colapso de productos (+ / -)
            $(document).on('show.bs.collapse', '.collapse', function() {
                var id = $(this).attr('id');
                $('button[data-target="#' + id + '"]').addClass('active').find('i').removeClass('fa-plus').addClass('fa-minus');
            });

            $(document).on('hide.bs.collapse', '.collapse', function() {
                var id = $(this).attr('id');
                $('button[data-target="#' + id + '"]').removeClass('active').find('i').removeClass('fa-minus').addClass('fa-plus');
            });
        });

        $(document).on("change", "#change-page-size", function() {
            getTablaVentas(1);
        });
        $(document).on("change", "#estatus_venta", function() {
            getTablaVentas(1);
        });

        $(document).on("input", "#filtrar_busqueda_venta", debounce(function(e) {
            getTablaVentas(1);
        }, 300));

        $(document).on("input", "#filtrar_busqueda", debounce(function(e) {
            getTablaVentas(1);
        }, 300));

        $(document).on("input", "#filtrar_busqueda_usuario", debounce(function(e) {
            getTablaVentas(1);
        }, 300));

        $(document).on("change", "#giro_empresa", function(e) {
            getTablaVentas(1);
        });

        $(document).on("click", "#confirm_desactiva_cliente", openConfirmDelete);
        $(document).on("click", "#confirm_activa_cliente", openConfirmActiva);
        $(document).on("click", "#confirm_elimina_cliente", openConfirmElimina);
        $(document).on("click", "#open_finaliza_venta", OpenFinalizaVenta);
        $(document).on("click", "#open_add_envio", OpenAddEnvio);
        $(document).on("click", "#open_add_envio_paqueteria", OpenAddEnvioPaqueteria);
        $(document).on("click", "#open_add_paqueteria", OpenAddPaqueteria);
        $(document).on("click", "#open_add_origen", OpenAddOrigen);
        $(document).on("click", "#open_add_destino", OpenAddDestino);

        $(document).on("click", "#filtrar-total", function() {
            let uso = $("#filtrar-total").attr("uso");
            let orden = $("#filtrar-total").attr("orden");

            if (uso == "false") {
                $("#filtrar-total").attr("uso", "true");
                $("#filtrar-total").attr("orden", "desc");
                $("#filtrar-total").html('Total <i class="fas fa-sort-down ml-1"></i>');
            } else if (orden === "desc") {
                $("#filtrar-total").attr("orden", "asc");
                $("#filtrar-total").html('Total <i class="fas fa-sort-up ml-1"></i>');
            } else if (orden === "asc") {
                $("#filtrar-total").attr("uso", "false");
                $("#filtrar-total").html('Total <i class="fas fa-sort ml-1" style="opacity: 0.65;"></i>');
            }

            getTablaVentas(1);
        });

        function getTablaVentas(page) {
            if (page == undefined) {
                page = 1;
                if ($('ul.pagination').is(":visible")) {
                    if ($('ul.pagination li').hasClass("active") == true) {
                        page = $('ul.pagination .active').text();
                    }
                }
            }

            var max_row = $('#change-page-size').val();
            var filtro_status_ventas = $('#estatus_venta').val();
            var filtrar_busqueda = $('#filtrar_busqueda').val();
            var filtrar_busqueda_usuario = $('#filtrar_busqueda_usuario').val();
            var filtrar_busqueda_venta = $('#filtrar_busqueda_venta').val();
            var filtrar_busqueda_fecha_inicio = $('#filtrar_busqueda_fecha_inicio').val();
            var filtrar_busqueda_fecha_final = $('#filtrar_busqueda_fecha_final').val();
            var filtrar_giro_empresa = $('#giro_empresa').val();
            if ($('#filtrar-total').attr("uso") == "true") {
                var filtrar_por = 'vet.total';
                var orden_por_total = $('#filtrar-total').attr("orden");
            } else {
                var filtrar_por = null;
                var orden_por_total = null;
            }

            var data_json = {
                "accion": "getTablaVentas",
                "page": page,
                "datos": {
                    "max_row": max_row,
                    "filtro_status_ventas": filtro_status_ventas,
                    "filtrar_busqueda": filtrar_busqueda,
                    "filtrar_busqueda_usuario": filtrar_busqueda_usuario,
                    "filtrar_busqueda_venta": filtrar_busqueda_venta,
                    "filtrar_busqueda_fecha_inicio": filtrar_busqueda_fecha_inicio,
                    "filtrar_busqueda_fecha_final": filtrar_busqueda_fecha_final,
                    "filtrar_giro_empresa": filtrar_giro_empresa,
                    "columna_orden": filtrar_por,
                    "orden": orden_por_total,
                }
            };

            ajaxSetup();
            $.ajax({
                data: data_json,
                url: '{{ route('path_ajax_ventas') }}',
                type: 'post',
                datatype: 'html',
                beforeSend: function() {
                    $('.popover').remove();
                    $("#tabla_cotizaciones").css('opacity', '0.4');
                },
                success: function(result) {
                    $("#tabla_cotizaciones").css('opacity', '1').html(result);
                    initVentasPopovers();
                    var total = $("#hidden-ventas-total").text().trim();
                    if (total !== '') {
                        $("#counter-val").text(total);
                    }
                },
                error: function(error) {
                    $("#tabla_cotizaciones").css('opacity', '1');
                    console.log(error);
                }
            });
        }

        // Exportar a Excel: construye URL con filtros actuales
        $(document).on('click', '#btn-exportar-ventas', function() {
            var params = new URLSearchParams({
                filtro_status_ventas:          $('#estatus_venta').val() || '',
                filtrar_busqueda:              $('#filtrar_busqueda').val() || '',
                filtrar_busqueda_venta:        $('#filtrar_busqueda_venta').val() || '',
                filtrar_busqueda_fecha_inicio: $('#filtrar_busqueda_fecha_inicio').val() || '',
                filtrar_busqueda_fecha_final:  $('#filtrar_busqueda_fecha_final').val() || '',
                filtrar_giro_empresa:          $('#giro_empresa').val() || '',
            });
            window.location.href = '{{ route('path_exportar_ventas') }}?' + params.toString();
        });

        function OpenFinalizaVenta(e) {
            e.preventDefault();
            var id_vta = $(this).attr("data-id-vta");
            var cod_venta = $(this).attr("data-cod-venta");
            swal({
                    title: "¿Estas seguro?",
                    text: "Se finalizará la venta: " + cod_venta,
                    icon: "warning",
                    buttons: true,
                    successMode: true,
                    buttons: ["Cancelar", "Si, Terminar ahora"],
                })
                .then((willTermina) => {
                    if (willTermina) {
                        confirmTerminaVta(id_vta);
                    } else {}
                });
        }

        function confirmTerminaVta(id_vta) {
            var id_vta = id_vta;
            var data_json = {
                "accion": "confirmTerminaVta",
                "datos": {
                    "id_vta": id_vta
                }
            }
            ajaxSetup();
            $.ajax({
                data: data_json,
                url: '{{ route('path_ajax_ventas') }}',
                type: 'post',
                datatype: 'html',
                beforeSend: function() {},
                success: function(result) {
                    console.log(result);
                    swal("Éxito!", "Se finalizó el proyecto correctamente!", "success");
                    getTablaVentas();
                },
                error: function(error) {
                    console.log(error);
                }
            });
        }

        function openConfirmDelete(e) {
            e.preventDefault();
            var id_coti = $(this).attr("data-id-coti");
            var data_json = {
                "accion": "openConfirmInfo",
                "datos": {
                    "id_coti": id_coti
                }
            }
            ajaxSetup();
            $.ajax({
                data: data_json,
                url: '{{ route('path_ajax_ventas') }}',
                type: 'post',
                datatype: 'html',
                beforeSend: function() {},
                success: function(result) {
                    console.log(result);
                    var id_coti = result.id_cotizacion;
                    var cod_cotizacion = result.cod_cotizacion;
                    swal({
                            title: "¿Estas seguro?",
                            text: "Si confirma se desactivará la cotización para el cliente: " +
                                cod_cotizacion,
                            icon: "warning",
                            buttons: true,
                            dangerMode: true,
                            buttons: ["Cancelar", "Si, Desactivar ahora"],
                        })
                        .then((willDelete) => {
                            if (willDelete) {
                                confirmDesactiva(id_coti);
                            } else {

                            }
                        });
                },
                error: function(error) {
                    console.log(error);
                }
            });
        }

        function confirmDesactiva(id_coti) {
            var id_coti = id_coti;
            var data_json = {
                "accion": "confirmDesactiva",
                "datos": {
                    "id_coti": id_coti
                }
            }
            ajaxSetup();
            $.ajax({
                data: data_json,
                url: '{{ route('path_ajax_ventas') }}',
                type: 'post',
                datatype: 'html',
                beforeSend: function() {},
                success: function(result) {
                    console.log(result);
                    swal("Éxito!", "Se ha desactivado correctamente!", "success");
                    getTablaVentas();
                },
                error: function(error) {
                    console.log(error);
                }
            });
        }

        function openConfirmActiva(e) {
            e.preventDefault();
            var id_coti = $(this).attr("data-id-coti");
            var data_json = {
                "accion": "openConfirmInfo",
                "datos": {
                    "id_coti": id_coti
                }
            }
            ajaxSetup();
            $.ajax({
                data: data_json,
                url: '{{ route('path_ajax_ventas') }}',
                type: 'post',
                datatype: 'html',
                beforeSend: function() {},
                success: function(result) {
                    console.log(result);
                    var id_coti = result.id_cotizacion;
                    var cod_cotizacion = result.cod_cotizacion;
                    swal({
                            title: "¿Estas seguro?",
                            text: "Si confirma se avtivará la cotización para el cliente: " +
                                cod_cotizacion,
                            icon: "warning",
                            buttons: true,
                            dangerMode: false,
                            buttons: ["Cancelar", "Si, Activar ahora"],
                        })
                        .then((willDelete) => {
                            if (willDelete) {
                                confirmActiva(id_coti);
                            } else {

                            }
                        });
                },
                error: function(error) {
                    console.log(error);
                }
            });
        }

        function confirmActiva(id_coti) {
            var id_coti = id_coti;
            var data_json = {
                "accion": "confirmActiva",
                "datos": {
                    "id_coti": id_coti
                }
            }
            ajaxSetup();
            $.ajax({
                data: data_json,
                url: '{{ route('path_ajax_ventas') }}',
                type: 'post',
                datatype: 'html',
                beforeSend: function() {},
                success: function(result) {
                    console.log(result);
                    swal("Éxito!", "Se ha Activado correctamente!", "success");
                    getTablaVentas();
                },
                error: function(error) {
                    console.log(error);
                }
            });
        }

        function openConfirmElimina(e) {
            e.preventDefault();
            var id_coti = $(this).attr("data-id-coti");
            var data_json = {
                "accion": "openConfirmInfo",
                "datos": {
                    "id_coti": id_coti
                }
            }
            ajaxSetup();
            $.ajax({
                data: data_json,
                url: '{{ route('path_ajax_ventas') }}',
                type: 'post',
                datatype: 'html',
                beforeSend: function() {},
                success: function(result) {
                    console.log(result);
                    var id_coti = result.id_cotizacion;
                    var cod_cotizacion = result.cod_cotizacion;
                    swal({
                            title: "¿Estas seguro?",
                            text: "Si confirma se ELIMINARÁ permantentemente la cotización: " +
                                cod_cotizacion,
                            icon: "warning",
                            buttons: true,
                            dangerMode: true,
                            buttons: ["Cancelar", "Si, ELIMINAR ahora"],
                        })
                        .then((willDelete) => {
                            if (willDelete) {
                                confirmElimina(id_coti);
                            } else {

                            }
                        });
                },
                error: function(error) {
                    console.log(error);
                }
            });
        }

        function confirmElimina(id_coti) {
            var id_coti = id_coti;
            var data_json = {
                "accion": "confirmElimina",
                "datos": {
                    "id_coti": id_coti
                }
            }
            ajaxSetup();
            $.ajax({
                data: data_json,
                url: '{{ route('path_ajax_ventas') }}',
                type: 'post',
                datatype: 'html',
                beforeSend: function() {},
                success: function(result) {
                    console.log(result);
                    swal("Éxito!", "Se ha Eliminado permantentemente!", "success");
                    getTablaVentas();
                },
                error: function(error) {
                    console.log(error);
                }
            });
        }

        // Agregamos envio
        function OpenAddEnvio(e) {
            // e.preventDefault();
            var id_coti = $(this).attr("data-id-vent");
            swal({
                title: "Agregar costo de envío",
                text: "Ingresa el costo de envío de esta venta:",
                content: {
                    element: "input",
                    attributes: {
                        placeholder: "$$$",
                        type: "number",
                        min: "0",
                        className: "form-control",
                        id: "costoEnvioInput"
                    },
                },
                icon: "info",
                buttons: ["Cancelar", "Agregar"],
            }).then((value) => {
                if (value) {
                    var costoEnvio = document.getElementById("costoEnvioInput").value;
                    if (costoEnvio === "") {
                        swal("Error", "Debes ingresar un monto válido para el envío.", "error");
                        return;
                    }

                    var data_json = {
                        "accion": "addEnvio",
                        "datos": {
                            "id_vta": id_coti,
                            "envio": parseFloat(costoEnvio)
                        }
                    };

                    ajaxSetup();
                    $.ajax({
                        data: data_json,
                        url: '{{ route('path_ajax_ventas') }}',
                        type: 'post',
                        datatype: 'json',
                        success: function(response) {
                            swal("¡Éxito!", "El costo de envío ha sido registrado correctamente.",
                                    "success")
                                .then(() => {
                                    getTablaVentas();
                                });
                        },
                        error: function(error) {
                            console.log(error);
                            swal("Error", "Hubo un problema al registrar el costo de envío.", "error");
                        }
                    });
                }
            });
        }

        // Agregar / Editar Envío Paquetería
        function OpenAddEnvioPaqueteria(e) {
            var id_vent = $(this).attr("data-id-vent");
            swal({
                title: "Costo de Envío Paquetería",
                text: "Ingresa el costo de envío vía paquetería:",
                content: {
                    element: "input",
                    attributes: {
                        placeholder: "$$$",
                        type: "number",
                        min: "0",
                        className: "form-control",
                        id: "costoEnvioPaqInput"
                    },
                },
                icon: "info",
                buttons: ["Cancelar", "Guardar"],
            }).then((value) => {
                if (value) {
                    var costo = document.getElementById("costoEnvioPaqInput").value;
                    if (costo === "") {
                        swal("Error", "Debes ingresar un monto válido.", "error");
                        return;
                    }
                    var data_json = {
                        "accion": "addEnvioPaqueteria",
                        "datos": {
                            "id_vta": id_vent,
                            "envio_paqueteria": parseFloat(costo)
                        }
                    };
                    ajaxSetup();
                    $.ajax({
                        data: data_json,
                        url: '{{ route('path_ajax_ventas') }}',
                        type: 'post',
                        datatype: 'json',
                        success: function(response) {
                            swal("¡Éxito!", "El costo de envío paquetería ha sido guardado.", "success")
                                .then(() => { getTablaVentas(); });
                        },
                        error: function(error) {
                            console.log(error);
                            swal("Error", "Hubo un problema al guardar el dato.", "error");
                        }
                    });
                }
            });
        }

        // Agregar / Editar Paquetería (selector con opción "Otros" manual)
        function OpenAddPaqueteria(e) {
            var id_vent = $(this).attr("data-id-vent");
            var current = $(this).attr("data-paqueteria") || "";

            // Construir el contenido HTML del modal
            var wrapper = document.createElement("div");
            wrapper.style.textAlign = "left";

            var selectLabel = document.createElement("label");
            selectLabel.textContent = "Selecciona la paquetería:";
            selectLabel.style.display = "block";
            selectLabel.style.marginBottom = "5px";

            var select = document.createElement("select");
            select.id = "paqueteriaSelect";
            select.className = "form-control";
            select.style.marginBottom = "8px";

            var opciones = ["Paquetexpress", "Pitic", "Otros"];
            opciones.forEach(function(op) {
                var opt = document.createElement("option");
                opt.value = op;
                opt.textContent = op;
                if (current === op) opt.selected = true;
                select.appendChild(opt);
            });
            // Si el valor actual no está en las opciones predefinidas, selecciona "Otros"
            if (current && !opciones.includes(current)) {
                select.value = "Otros";
            }

            var inputOtros = document.createElement("input");
            inputOtros.type = "text";
            inputOtros.id = "paqueteriaOtrosInput";
            inputOtros.className = "form-control";
            inputOtros.placeholder = "Nombre de la paquetería";
            inputOtros.style.display = (select.value === "Otros") ? "block" : "none";
            if (current && !opciones.includes(current)) {
                inputOtros.value = current;
            }

            select.addEventListener("change", function() {
                inputOtros.style.display = (this.value === "Otros") ? "block" : "none";
            });

            wrapper.appendChild(selectLabel);
            wrapper.appendChild(select);
            wrapper.appendChild(inputOtros);

            swal({
                title: "Paquetería",
                content: wrapper,
                icon: "info",
                buttons: ["Cancelar", "Guardar"],
            }).then((value) => {
                if (value) {
                    var selectEl = document.getElementById("paqueteriaSelect");
                    var inputEl = document.getElementById("paqueteriaOtrosInput");
                    var paqueteria = selectEl.value === "Otros" ? inputEl.value.trim() : selectEl.value;
                    if (!paqueteria) {
                        swal("Error", "Debes indicar la paquetería.", "error");
                        return;
                    }
                    var data_json = {
                        "accion": "addPaqueteria",
                        "datos": {
                            "id_vta": id_vent,
                            "paqueteria": paqueteria
                        }
                    };
                    ajaxSetup();
                    $.ajax({
                        data: data_json,
                        url: '{{ route('path_ajax_ventas') }}',
                        type: 'post',
                        datatype: 'json',
                        success: function(response) {
                            swal("¡Éxito!", "La paquetería ha sido guardada.", "success")
                                .then(() => { getTablaVentas(); });
                        },
                        error: function(error) {
                            console.log(error);
                            swal("Error", "Hubo un problema al guardar el dato.", "error");
                        }
                    });
                }
            });
        }

        // Agregar / Editar Origen
        function OpenAddOrigen(e) {
            var id_vent = $(this).attr("data-id-vent");
            var current = $(this).attr("data-valor") || "";
            swal({
                title: "Origen de la venta",
                text: "Ingresa la entidad de origen:",
                content: {
                    element: "input",
                    attributes: {
                        placeholder: "Origen",
                        type: "text",
                        className: "form-control",
                        id: "origenInput",
                        value: current
                    },
                },
                icon: "info",
                buttons: ["Cancelar", "Guardar"],
            }).then((value) => {
                if (value) {
                    var origen = document.getElementById("origenInput").value.trim();
                    var data_json = {
                        "accion": "addOrigen",
                        "datos": {
                            "id_vta": id_vent,
                            "origen": origen
                        }
                    };
                    ajaxSetup();
                    $.ajax({
                        data: data_json,
                        url: '{{ route('path_ajax_ventas') }}',
                        type: 'post',
                        datatype: 'json',
                        success: function(response) {
                            swal("¡Éxito!", "El origen ha sido guardado.", "success")
                                .then(() => { getTablaVentas(); });
                        },
                        error: function(error) {
                            console.log(error);
                            swal("Error", "Hubo un problema al guardar el dato.", "error");
                        }
                    });
                }
            });
        }

        // Agregar / Editar Destino
        function OpenAddDestino(e) {
            var id_vent = $(this).attr("data-id-vent");
            var current = $(this).attr("data-valor") || "";
            swal({
                title: "Destino de la venta",
                text: "Ingresa la entidad de destino:",
                content: {
                    element: "input",
                    attributes: {
                        placeholder: "Destino",
                        type: "text",
                        className: "form-control",
                        id: "destinoInput",
                        value: current
                    },
                },
                icon: "info",
                buttons: ["Cancelar", "Guardar"],
            }).then((value) => {
                if (value) {
                    var destino = document.getElementById("destinoInput").value.trim();
                    var data_json = {
                        "accion": "addDestino",
                        "datos": {
                            "id_vta": id_vent,
                            "destino": destino
                        }
                    };
                    ajaxSetup();
                    $.ajax({
                        data: data_json,
                        url: '{{ route('path_ajax_ventas') }}',
                        type: 'post',
                        datatype: 'json',
                        success: function(response) {
                            swal("¡Éxito!", "El destino ha sido guardado.", "success")
                                .then(() => { getTablaVentas(); });
                        },
                        error: function(error) {
                            console.log(error);
                            swal("Error", "Hubo un problema al guardar el dato.", "error");
                        }
                    });
                }
            });
        }

        // ==========================================
        // GESTIÓN UNIFICADA DE LOGÍSTICA Y ENVÍOS
        // ==========================================
        var listaPaqueterias = ["Paquetexpress", "Pitic", "Tresguerras", "Castores", "DHL", "FedEx", "Estafeta", "Flecha Amarilla", "Transporte Propio / Local"];

        $(document).on("click", ".open-modal-logistica", function(e) {
            e.preventDefault();
            var btn = $(this);
            var idVta = btn.attr("data-id-vent");
            var codVenta = btn.attr("data-cod-venta") || "—";
            var cliente = btn.attr("data-cliente") || "—";
            var envio = btn.attr("data-envio") || "";
            var envioPaq = btn.attr("data-envio-paqueteria") || "";
            var paqueteria = btn.attr("data-paqueteria") || "";
            var fechaEnvio = btn.attr("data-fecha-envio") || "";
            var origen = btn.attr("data-origen") || "";
            var destino = btn.attr("data-destino") || "";

            // Datos segundo envío
            var envio2 = btn.attr("data-envio-2") || "";
            var origen2 = btn.attr("data-origen-2") || "";
            var destino2 = btn.attr("data-destino-2") || "";
            var envioPaq2 = btn.attr("data-envio-paqueteria-2") || "";
            var paqueteria2 = btn.attr("data-paqueteria-2") || "";
            var fechaEnvio2 = btn.attr("data-fecha-envio-2") || "";

            // Llenar datos principales
            $("#modal_log_id_venta").val(idVta);
            $("#modal_log_cod_venta").text(codVenta);
            $("#modal_log_cliente").text(cliente);
            $("#modal_log_envio").val((envio !== "" && parseFloat(envio) > 0) ? parseFloat(envio) : "");
            $("#modal_log_origen").val(origen);
            $("#modal_log_destino").val(destino);

            // Primer envío paquetería
            $("#modal_log_envio_paqueteria").val((envioPaq !== "" && parseFloat(envioPaq) > 0) ? parseFloat(envioPaq) : "");
            $("#modal_log_fecha_envio").val(fechaEnvio);
            if (paqueteria && listaPaqueterias.includes(paqueteria)) {
                $("#modal_log_paqueteria_select").val(paqueteria);
                $("#modal_log_paqueteria_otra").val("").hide();
            } else if (paqueteria) {
                $("#modal_log_paqueteria_select").val("Otros");
                $("#modal_log_paqueteria_otra").val(paqueteria).show();
            } else {
                $("#modal_log_paqueteria_select").val("");
                $("#modal_log_paqueteria_otra").val("").hide();
            }

            // Segundo envío completo
            var tieneSegundoEnvio = (envioPaq2 !== "" && parseFloat(envioPaq2) > 0) || 
                                    (paqueteria2 !== "") || 
                                    (fechaEnvio2 !== "") || 
                                    (envio2 !== "" && parseFloat(envio2) > 0) || 
                                    (origen2 !== "") || 
                                    (destino2 !== "");

            if (tieneSegundoEnvio) {
                $("#check_segundo_envio").prop("checked", true);
                $("#seccion_segundo_envio").show();
                $("#modal_log_envio_2").val((envio2 !== "" && parseFloat(envio2) > 0) ? parseFloat(envio2) : "");
                $("#modal_log_origen_2").val(origen2);
                $("#modal_log_destino_2").val(destino2);
                $("#modal_log_envio_paqueteria_2").val((envioPaq2 !== "" && parseFloat(envioPaq2) > 0) ? parseFloat(envioPaq2) : "");
                $("#modal_log_fecha_envio_2").val(fechaEnvio2);
                if (paqueteria2 && listaPaqueterias.includes(paqueteria2)) {
                    $("#modal_log_paqueteria_select_2").val(paqueteria2);
                    $("#modal_log_paqueteria_otra_2").val("").hide();
                } else if (paqueteria2) {
                    $("#modal_log_paqueteria_select_2").val("Otros");
                    $("#modal_log_paqueteria_otra_2").val(paqueteria2).show();
                } else {
                    $("#modal_log_paqueteria_select_2").val("");
                    $("#modal_log_paqueteria_otra_2").val("").hide();
                }
            } else {
                $("#check_segundo_envio").prop("checked", false);
                $("#seccion_segundo_envio").hide();
                $("#modal_log_envio_2").val("");
                $("#modal_log_origen_2").val("");
                $("#modal_log_destino_2").val("");
                $("#modal_log_envio_paqueteria_2").val("");
                $("#modal_log_fecha_envio_2").val("");
                $("#modal_log_paqueteria_select_2").val("");
                $("#modal_log_paqueteria_otra_2").val("").hide();
            }

            $("#modalLogisticaEnvio").modal("show");
        });

        // Copiar dirección del destino 1 al destino 2
        $(document).on("click", "#btn_copiar_destino", function(e) {
            e.preventDefault();
            var dirPrincipal = $("#modal_log_destino").val();
            $("#modal_log_destino_2").val(dirPrincipal).focus();
        });

        // Alternar select "Otros" para paquetería 1
        $(document).on("change", "#modal_log_paqueteria_select", function() {
            if ($(this).val() === "Otros") {
                $("#modal_log_paqueteria_otra").show().focus();
            } else {
                $("#modal_log_paqueteria_otra").hide().val("");
            }
        });

        // Alternar select "Otros" para paquetería 2
        $(document).on("change", "#modal_log_paqueteria_select_2", function() {
            if ($(this).val() === "Otros") {
                $("#modal_log_paqueteria_otra_2").show().focus();
            } else {
                $("#modal_log_paqueteria_otra_2").hide().val("");
            }
        });

        // Checkbox segundo envío
        $(document).on("change", "#check_segundo_envio", function() {
            if ($(this).is(":checked")) {
                $("#seccion_segundo_envio").slideDown(200);
            } else {
                $("#seccion_segundo_envio").slideUp(200);
            }
        });

        // Guardar logística unificada
        $(document).on("click", "#btn_guardar_logistica", function(e) {
            e.preventDefault();
            var idVta = $("#modal_log_id_venta").val();
            if (!idVta) return;

            var envio = $("#modal_log_envio").val();
            var origen = $("#modal_log_origen").val();
            var destino = $("#modal_log_destino").val();

            // Paquetería 1
            var selPaq = $("#modal_log_paqueteria_select").val();
            var paqueteria = selPaq === "Otros" ? $("#modal_log_paqueteria_otra").val().trim() : selPaq;
            var envioPaq = $("#modal_log_envio_paqueteria").val();
            var fechaEnvio = $("#modal_log_fecha_envio").val();

            // Segundo envío
            var habilitarSegundo = $("#check_segundo_envio").is(":checked") ? 1 : 0;
            var envio2 = $("#modal_log_envio_2").val();
            var origen2 = $("#modal_log_origen_2").val();
            var destino2 = $("#modal_log_destino_2").val();
            var selPaq2 = $("#modal_log_paqueteria_select_2").val();
            var paqueteria2 = selPaq2 === "Otros" ? $("#modal_log_paqueteria_otra_2").val().trim() : selPaq2;
            var envioPaq2 = $("#modal_log_envio_paqueteria_2").val();
            var fechaEnvio2 = $("#modal_log_fecha_envio_2").val();

            var dataJson = {
                "accion": "guardarLogisticaEnvio",
                "datos": {
                    "id_vta": idVta,
                    "envio": envio,
                    "origen": origen,
                    "destino": destino,
                    "paqueteria": paqueteria,
                    "envio_paqueteria": envioPaq,
                    "fecha_envio_paqueteria": fechaEnvio,
                    "habilitar_segundo_envio": habilitarSegundo,
                    "envio_2": envio2,
                    "origen_2": origen2,
                    "destino_2": destino2,
                    "paqueteria_2": paqueteria2,
                    "envio_paqueteria_2": envioPaq2,
                    "fecha_envio_paqueteria_2": fechaEnvio2
                }
            };

            var btn = $(this);
            btn.prop("disabled", true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Guardando...');

            ajaxSetup();
            $.ajax({
                data: dataJson,
                url: '{{ route('path_ajax_ventas') }}',
                type: 'post',
                dataType: 'json',
                success: function(response) {
                    btn.prop("disabled", false).html('<i class="fas fa-save mr-1"></i> Guardar Cambios');
                    $("#modalLogisticaEnvio").modal("hide");
                    swal("¡Éxito!", "La información de envío y logística ha sido actualizada correctamente.", "success")
                        .then(() => {
                            getTablaVentas();
                        });
                },
                error: function(err) {
                    btn.prop("disabled", false).html('<i class="fas fa-save mr-1"></i> Guardar Cambios');
                    console.log(err);
                    swal("Error", "Ocurrió un problema al guardar la información de logística.", "error");
                }
            });
        });
    </script>
@stop
