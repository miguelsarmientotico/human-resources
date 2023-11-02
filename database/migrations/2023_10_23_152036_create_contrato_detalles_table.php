<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContratoDetallesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('contrato_detalle', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('tipo_detalle_id');
            $table->unsignedInteger('detalle_id');
            $table->unsignedInteger('rol_informacion_documento_legajo_id');
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('tipo_detalle_id')->references('id')->on('tipo_detalles')->onUpdate('cascade');
            $table->foreign('detalle_id')->references('id')->on('detalles')->onUpdate('cascade');
            $table->foreign('rol_informacion_documento_legajo_id')->references('id')->on('rol_informacion_documento_legajos')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('contrato_detalle');
    }
}
