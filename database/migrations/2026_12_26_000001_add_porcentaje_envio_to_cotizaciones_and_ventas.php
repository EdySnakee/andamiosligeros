<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddPorcentajeEnvioToCotizacionesAndVentas extends Migration
{
    /**
     * Verifica la existencia de una columna de forma compatible con MySQL 5.7/8 y Laravel 5.2.
     *
     * @param string $table
     * @param string $column
     * @return bool
     */
    private function hasColumnCompat($table, $column)
    {
        return count(DB::select("SHOW COLUMNS FROM `{$table}` LIKE '{$column}'")) > 0;
    }

    /**
     * Agrega la columna porcentaje_envio a cotizaciones y ventas.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('cotizaciones') && !$this->hasColumnCompat('cotizaciones', 'porcentaje_envio')) {
            Schema::table('cotizaciones', function (Blueprint $table) {
                $table->decimal('porcentaje_envio', 5, 2)->nullable()->after('envio');
            });
        }

        if (Schema::hasTable('ventas') && !$this->hasColumnCompat('ventas', 'porcentaje_envio')) {
            Schema::table('ventas', function (Blueprint $table) {
                $table->decimal('porcentaje_envio', 5, 2)->nullable()->after('envio');
            });
        }
    }

    /**
     * Revierte la columna porcentaje_envio en cotizaciones y ventas.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasTable('cotizaciones') && $this->hasColumnCompat('cotizaciones', 'porcentaje_envio')) {
            Schema::table('cotizaciones', function (Blueprint $table) {
                $table->dropColumn('porcentaje_envio');
            });
        }

        if (Schema::hasTable('ventas') && $this->hasColumnCompat('ventas', 'porcentaje_envio')) {
            Schema::table('ventas', function (Blueprint $table) {
                $table->dropColumn('porcentaje_envio');
            });
        }
    }
}
