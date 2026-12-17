<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class CreateDetalleProductoGaleriaTable extends Migration
{
    /**
     * Crea la tabla de galería de imágenes para fichas técnicas de productos.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('detalle_producto_galeria')) {
            Schema::create('detalle_producto_galeria', function (Blueprint $table) {
                $table->increments('id_imagen');
                $table->integer('id_producto')->index();
                $table->string('archivo', 255);
                $table->string('alt', 255)->nullable();
                $table->integer('orden')->default(0);
                $table->dateTime('created_at')->nullable();
            });
        }
    }

    /**
     * Revierte la creación de la tabla de galería.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasTable('detalle_producto_galeria')) {
            Schema::drop('detalle_producto_galeria');
        }
    }
}
