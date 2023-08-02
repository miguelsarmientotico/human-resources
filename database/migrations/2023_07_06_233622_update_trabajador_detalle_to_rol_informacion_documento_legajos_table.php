<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTrabajadorDetalleToRolInformacionDocumentoLegajosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('rol_informacion_documento_legajos', function (Blueprint $table) {
            $table->unsignedInteger('trabajador_detalle_id')->nullable();
            $table->foreign('trabajador_detalle_id')->references('id')->on('trabajador_detalles')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('rol_informacion_documento_legajos', function (Blueprint $table) {
            //
        });
    }
}
