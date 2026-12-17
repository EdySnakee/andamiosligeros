<div class="container-fluid">

  <!-- Page Heading -->
  @if($accion == "agregar")
    <h1 class="h3 mb-2 text-gray-800" id="tipo_accion" data-accion="agregar">Agregar producto</h1>
    <p class="mb-4">Módulo para agregar productos</p>
  @elseif($accion == "editar")
    <h1 class="h3 mb-2 text-gray-800" id="tipo_accion" data-accion="editar">Editar producto</h1>
    <p class="mb-4">Módulo para editar productos</p>
  @endif

  <!-- DataTales Example -->
  @if($accion == "agregar")
    <form enctype="multipart/form-data" id="form_post_producto" class="row" method="post">
      <div class="col-xl-12 col-lg-12" id="select_plantilla">
        @include('app_redes.modulos.productos.accion_producto.plantillas_fichas_tecnicas.plantilla1')
      </div>
    </form>
  @elseif($accion == "editar")
    <form enctype="multipart/form-data" id="form_edit_producto" class="row" method="post">
      <div class="col-xl-12 col-lg-12" id="select_plantilla">
        @include('app_redes.modulos.productos.accion_producto.plantillas_fichas_tecnicas.plantilla1')
      </div>
    </form>
  @endif

  
</div>