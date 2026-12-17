@extends('layouts.app_redes')

@section('css')
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/highlight.js/10.5.0/styles/default.min.css">

@stop

@section('content')
    @include('app_redes.modulos.productos.accion_producto.contenido_accion_producto')
@stop

@section('js')
<script src="{{url('script/dist/bootstrap-tagsinput.min.js')}}"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/highlight.js/10.5.0/highlight.min.js"></script>
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>

@if($accion == "editar")
<script>
    $( document ).ready(function() {
        var toolbarOptions = [
            ['bold', 'italic', 'underline', 'strike'],        // toggled buttons
            ['blockquote', 'code-block'],

            [{'header': 1}, {'header': 2}],               // custom button values
            [{'list': 'ordered'}, {'list': 'bullet'}],
            [{'script': 'sub'}, {'script': 'super'}],      // superscript/subscript
            [{'indent': '-1'}, {'indent': '+1'}],          // outdent/indent
            [{'direction': 'rtl'}],                         // text direction
            [{'size': ['small', false, 'large', 'huge']}],  // custom dropdown
            [{'header': [1, 2, 3, 4, 5, 6, false]}],
            [{'color': []}, {'background': []}],          // dropdown with defaults from theme
            [{'font': []}],
            [{'align': []}],
            ['link'],          // add's image support
            ['clean']
        ];

        quill = new Quill('#contenedor_editable', {
            modules: {
                syntax: true,
                toolbar: toolbarOptions,
            },
            theme: 'snow'
        });

        quill.on('text-change', function (delta, oldDelta, source) {
            $('#primer_contenido').text($("#contenedor_editable > .ql-editor").html());
        });

        quill = new Quill('#contenedor_editable2', {
            modules: {
                syntax: true,
                toolbar: toolbarOptions,
            },
            theme: 'snow'
        });

        quill.on('text-change', function (delta, oldDelta, source) {
            $('#segundo_contenido').text($("#contenedor_editable2 > .ql-editor").html());
        });

        quill = new Quill('#contenedor_editable3', {
            modules: {
                syntax: true,
                toolbar: toolbarOptions,
            },
            theme: 'snow'
        });

        quill.on('text-change', function (delta, oldDelta, source) {
            $('#tercer_contenido').text($("#contenedor_editable3 > .ql-editor").html());
        });

        quill.getModule('toolbar').addHandler('image', () => {
            selectLocalImage()
        });

        $('.dropify').dropify({
            messages: {
                default: 'Arrastra y suelta una imagen o da click',
                replace: 'Arrastra y suelta una imagen o da click para reemplazar imagen',
                remove:  'Eliminar',
                error:   'El archivo no cuenta con el formato solicitado'
            }
        });

        inicializarSortableGaleria();
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
<script>
var galeriaSortableInstance = null;

function inicializarSortableGaleria() {
    var grid = document.getElementById('galeria_sortable');
    if (!grid || typeof Sortable === 'undefined') {
        return;
    }
    if (galeriaSortableInstance) {
        galeriaSortableInstance.destroy();
        galeriaSortableInstance = null;
    }
    galeriaSortableInstance = new Sortable(grid, {
        animation: 150,
        ghostClass: 'sortable-ghost',
        onEnd: function () {
            var idProducto = $('#galeria_lista').data('id-producto');
            var ids = [];
            $('#galeria_sortable .galeria-item').each(function (idx) {
                ids.push($(this).data('id'));
                $(this).find('.galeria-item-orden').html('<i class="fas fa-grip-vertical"></i> #' + (idx + 1));
            });

            ajaxSetup();
            $.ajax({
                url: '{{ route("ajax_productos_path") }}',
                type: 'POST',
                dataType: 'json',
                data: {
                    accion: 'ordenarGaleria',
                    id_producto: idProducto,
                    ids: ids
                }
            });
        }
    });
}

function refrescarListaGaleria(idProducto) {
    ajaxSetup();
    return $.ajax({
        url: '{{ route("ajax_productos_path") }}',
        type: 'POST',
        dataType: 'html',
        data: {
            accion: 'listarGaleria',
            id_producto: idProducto
        },
        success: function (html) {
            $('#galeria_lista').html(html);
            inicializarSortableGaleria();
        }
    });
}

$(document).on('click', '#btn_subir_galeria', function () {
    var input = document.getElementById('galeria_input');
    if (!input || !input.files || input.files.length === 0) {
        swal('Atención', 'Selecciona al menos una imagen para subir.', 'info');
        return;
    }

    var idProducto = $('#galeria_lista').data('id-producto');
    var archivos = Array.prototype.slice.call(input.files);
    var total = archivos.length;
    var errores = [];
    var $btn = $(this);
    var $progreso = $('#galeria_progreso');

    $btn.prop('disabled', true);
    $progreso.show();

    var cadena = $.Deferred().resolve().promise();

    archivos.forEach(function (archivo, idx) {
        cadena = cadena.then(function () {
            $progreso.text('Subiendo ' + (idx + 1) + '/' + total + ': ' + archivo.name + '...');

            var formData = new FormData();
            formData.append('accion', 'subirImagenGaleria');
            formData.append('id_producto', idProducto);
            formData.append('imagen', archivo);
            formData.append('_token', $('meta[name=csrf-token]').attr('content'));

            ajaxSetup();
            return $.ajax({
                url: '{{ route("ajax_productos_path") }}',
                type: 'POST',
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                dataType: 'json'
            }).then(function (resp) {
                if (!resp || !resp.ok) {
                    errores.push(archivo.name + ': ' + (resp && resp.msg ? resp.msg : 'Error al subir'));
                }
            }, function () {
                errores.push(archivo.name + ': No se pudo completar la carga');
            });
        });
    });

    cadena.always(function () {
        input.value = '';
        $btn.prop('disabled', false);
        $progreso.hide().text('');

        refrescarListaGaleria(idProducto).always(function () {
            if (errores.length > 0) {
                swal('Algunas imágenes no se subieron', errores.join('\n'), 'warning');
            } else {
                swal('Listo', 'Se subieron ' + total + (total === 1 ? ' imagen' : ' imágenes') + ' a la galería.', 'success');
            }
        });
    });
});

$(document).on('click', '.btn-eliminar-galeria', function () {
    var idImagen = $(this).data('id');
    var idProducto = $('#galeria_lista').data('id-producto');

    swal({
        title: '¿Eliminar imagen?',
        text: 'Esta imagen se quitará de la galería del producto.',
        icon: 'warning',
        buttons: ['Cancelar', 'Sí, eliminar'],
        dangerMode: true
    }).then(function (confirmar) {
        if (!confirmar) {
            return;
        }
        ajaxSetup();
        $.ajax({
            url: '{{ route("ajax_productos_path") }}',
            type: 'POST',
            dataType: 'json',
            data: {
                accion: 'eliminarImagenGaleria',
                id_imagen: idImagen
            },
            success: function (resp) {
                if (resp && resp.ok) {
                    refrescarListaGaleria(idProducto);
                } else {
                    swal('Error', (resp && resp.msg) ? resp.msg : 'No se pudo eliminar la imagen.', 'error');
                }
            },
            error: function () {
                swal('Error', 'Ocurrió un problema al eliminar la imagen.', 'error');
            }
        });
    });
});
</script>
@endif

<script>
var quill = null;

function selectLocalImage() {
    const input = document.createElement('input');
    input.setAttribute('type', 'file');
    input.click();

    // Listen upload local image and save to server
    input.onchange = () => {
        const file = input.files[0];

        // file type is only image.
        if (/^image\//.test(file.type)) {
            imageHandler(file);
        } else {
            console.warn('You could only upload images.');
        }
    };
}

function imageHandler(image) {
    var formData = new FormData();
    formData.append('image', image);
    formData.append('_token', $('meta[name=csrf-token]').attr("content"));

    $.ajax({
        type: "POST",
        url: '{{route("ajax_images_quill_path")}}',
        data: formData,
        processData: false,
        contentType: false,
        success: function (response) {
        	console.log(response);
            if (response.url) {
                insertToEditor(response.url, quill);
            }
            /*
            */
        }
    });
}

function insertToEditor(url, editor) {
    const range = editor.getSelection();
    editor.insertEmbed(range.index, 'image', url);
}

function iniciaQuill() {
    var toolbarOptions = [
        ['bold', 'italic', 'underline', 'strike'],        // toggled buttons
        ['blockquote', 'code-block'],

        [{'header': 1}, {'header': 2}],               // custom button values
        [{'list': 'ordered'}, {'list': 'bullet'}],
        [{'script': 'sub'}, {'script': 'super'}],      // superscript/subscript
        [{'indent': '-1'}, {'indent': '+1'}],          // outdent/indent
        [{'direction': 'rtl'}],                         // text direction
        [{'size': ['small', false, 'large', 'huge']}],  // custom dropdown
        [{'header': [1, 2, 3, 4, 5, 6, false]}],
        [{'color': []}, {'background': []}],          // dropdown with defaults from theme
        [{'font': []}],
        [{'align': []}],
        ['link'],          // add's image support
        ['clean']
    ];

    quill = new Quill('#contenedor_editable', {
        modules: {
            syntax: true,
            toolbar: toolbarOptions,
        },
        theme: 'snow'
    });

    quill.on('text-change', function (delta, oldDelta, source) {
        $('#primer_contenido').text($("#contenedor_editable > .ql-editor").html());
    });

    quill = new Quill('#contenedor_editable2', {
        modules: {
            syntax: true,
            toolbar: toolbarOptions,
        },
        theme: 'snow'
    });

    quill.on('text-change', function (delta, oldDelta, source) {
        $('#segundo_contenido').text($("#contenedor_editable2 > .ql-editor").html());
    });

    quill = new Quill('#contenedor_editable3', {
        modules: {
            syntax: true,
            toolbar: toolbarOptions,
        },
        theme: 'snow'
    });

    quill.on('text-change', function (delta, oldDelta, source) {
        $('#tercer_contenido').text($("#contenedor_editable3 > .ql-editor").html());
    });

    quill.getModule('toolbar').addHandler('image', () => {
        selectLocalImage()
    });
}
</script>


@if($accion == "agregar")
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
@endif

<script>

function iniciaDropify() {
    $('.dropify').dropify({
        messages: {
            default: 'Arrastra y suelta una imagen o da click',
            replace: 'Arrastra y suelta una imagen o da click para reemplazar imagen',
            remove:  'Eliminar',
            error:   'El archivo no cuenta con el formato solicitado'
        }
    });
}

@if($accion == "agregar")
var galeriaInicialCola = [];
var galeriaInicialSeq = 0;
var galeriaInicialSortable = null;

function actualizarVisibilidadGaleriaAgregar() {
    var giro = $('#giro_producto').val();
    if (giro === 'al') {
        $('#bloque_galeria_agregar').show();
    } else {
        $('#bloque_galeria_agregar').hide();
    }
}

function renderizarGaleriaInicial() {
    var $grid = $('#galeria_inicial_preview');
    var $vacia = $('#galeria_inicial_vacia');
    $grid.empty();

    if (!galeriaInicialCola.length) {
        $vacia.show();
        return;
    }
    $vacia.hide();

    galeriaInicialCola.forEach(function (item, idx) {
        var $card = $('<div class="galeria-item"></div>').attr('data-uid', item.uid);
        $card.append($('<img>').attr('src', item.url).attr('alt', item.file.name));
        $card.append(
            $('<button type="button" class="btn-quitar-galeria-inicial" title="Quitar imagen"><i class="fas fa-times-circle"></i></button>')
                .attr('data-uid', item.uid)
        );
        $card.append($('<div class="galeria-item-orden"><i class="fas fa-grip-vertical"></i> #' + (idx + 1) + '</div>'));
        $grid.append($card);
    });

    if (typeof Sortable !== 'undefined') {
        if (galeriaInicialSortable) {
            galeriaInicialSortable.destroy();
            galeriaInicialSortable = null;
        }
        galeriaInicialSortable = new Sortable($grid[0], {
            animation: 150,
            ghostClass: 'sortable-ghost',
            onEnd: function () {
                var nuevoOrden = [];
                $grid.find('.galeria-item').each(function (idx) {
                    var uid = parseInt($(this).attr('data-uid'), 10);
                    var encontrado = galeriaInicialCola.find(function (it) { return it.uid === uid; });
                    if (encontrado) {
                        nuevoOrden.push(encontrado);
                    }
                    $(this).find('.galeria-item-orden').html('<i class="fas fa-grip-vertical"></i> #' + (idx + 1));
                });
                galeriaInicialCola = nuevoOrden;
            }
        });
    }
}

$(document).on('change', '#giro_producto', actualizarVisibilidadGaleriaAgregar);

$(document).on('change', '#galeria_inicial_input', function () {
    var files = this.files ? Array.prototype.slice.call(this.files) : [];
    var errores = [];
    var extPermitidas = ['jpg', 'jpeg', 'png', 'webp'];

    files.forEach(function (file) {
        var partes = file.name.split('.');
        var ext = partes.length > 1 ? partes.pop().toLowerCase() : '';
        if (extPermitidas.indexOf(ext) === -1) {
            errores.push(file.name + ': formato no permitido (usa JPG, PNG o WEBP).');
            return;
        }
        if (file.size > 8 * 1024 * 1024) {
            errores.push(file.name + ': supera el tamaño máximo de 8 MB.');
            return;
        }
        galeriaInicialSeq++;
        galeriaInicialCola.push({
            uid: galeriaInicialSeq,
            file: file,
            url: URL.createObjectURL(file)
        });
    });

    this.value = '';
    renderizarGaleriaInicial();

    if (errores.length > 0) {
        swal('Algunas imágenes se omitieron', errores.join('\n'), 'warning');
    }
});

$(document).on('click', '.btn-quitar-galeria-inicial', function () {
    var uid = parseInt($(this).attr('data-uid'), 10);
    galeriaInicialCola = galeriaInicialCola.filter(function (item) {
        if (item.uid === uid) {
            try { URL.revokeObjectURL(item.url); } catch (e) {}
            return false;
        }
        return true;
    });
    renderizarGaleriaInicial();
});

$(document).ready(function() {
    iniciaDropify();
    iniciaQuill();
    actualizarVisibilidadGaleriaAgregar();
});
@endif

$(document).on("click", ".select_plantilla", seleccionaPlantilla);
function seleccionaPlantilla () {
    var num_plantilla = $(this).attr("data-plantilla");
    var tipo_accion = $("#tipo_accion").attr("data-accion");
    if (num_plantilla == 1) {
        $("#plantilla2").removeClass("pactive");
        $("#plantilla1").addClass("pactive");
    }
    if (num_plantilla == 2) {
        $("#plantilla1").removeClass("pactive");
        $("#plantilla2").addClass("pactive");
    }
    var data_json = {
        "accion":"seleccionaPlantilla",
        "datos":{
            'tipo_accion' : tipo_accion,
            'num_plantilla' : num_plantilla
        }
    }
    ajaxSetup();
    $.ajax({
        data:  data_json,
        url:   '{{ route("ajax_productos_path") }}',
        type:  'post',
        dataType:'html',
        beforeSend: function () {
        },
        success:  function (result) {
            $("#select_plantilla").html(result);
            iniciaDropify();
            iniciaQuill();
        },
        error: function(error){
            console.log(error);
        }
    });
}


$(function(){
    $("#form_post_producto").on("submit", function(e){
        e.preventDefault();
        var formData = new FormData(this); 
        formData.append("accion", "addProducto");
        if ($('#giro_producto').val() === 'al' && typeof galeriaInicialCola !== 'undefined' && galeriaInicialCola.length > 0) {
            galeriaInicialCola.forEach(function (item) {
                formData.append('galeria_inicial[]', item.file);
            });
        }
        
        ajaxSetup();
        $.ajax({
            url: '{{ route("ajax_productos_path") }}',
            type: "post",
            dataType: "html",
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            beforeSend: function () {
                swal({
                  title: "Guardando producto...",
                  text: "Espere mientras termina el proeceso",
                  buttons: false
                });
            },
            success:  function (result) {
                if (result == 1) {
                    swal({
                          title: "Felicidades",
                          text: "Se ha guardado el producto correctamente",
                          icon: "success",
                          buttons: true,
                          buttons: ["Ver artículos", "Agregar otro producto"],
                        })
                        .then((willDelete) => {
                          if (willDelete) {
                            location.reload();
                          } else {
                            window.location.href = "{{url('sb-admin/productos')}}";
                          }
                        });
                }else{
                    swal("Ups!", "Ocurrio un error!", "error");
                };
                
            },
            error: function(error){
                console.log(error);
            }
        })
    });
});

$(function(){
    $("#form_edit_producto").on("submit", function(e){
        e.preventDefault();
        var formData = new FormData(this); 
        formData.append("accion", "editProducto");
        
        ajaxSetup();
        $.ajax({
            url: '{{ route("ajax_productos_path") }}',
            type: "post",
            dataType: "html",
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            beforeSend: function () {
                swal({
                  title: "Editando producto...",
                  text: "Espere mientras termina el proeceso",
                  buttons: false
                });
            },
            success:  function (result) {
                if (result == 1) {
                    swal({
                          title: "Felicidades",
                          text: "Se ha guardado el producto correctamente",
                          icon: "success",
                          buttons: true,
                          buttons: ["Ver productos", "Seguir editando"],
                        })
                        .then((willDelete) => {
                          if (willDelete) {
                            location.reload();
                          } else {
                            window.location.href = "{{url('sb-admin/productos')}}";
                          }
                        });
                }else{
                    swal("Ups!", "Ocurrio un error!", "error");
                };
                
            },
            error: function(error){
                console.log(error);
            }
        })
    });
});

</script>
@stop