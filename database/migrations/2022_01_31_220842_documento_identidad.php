<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DocumentoIdentidad extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //
        Schema::create('documento_identidad', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de documento de identidad');
            $table->string('numero_documento', 35)->comment('Descripcion del de documento de identidad');
            $table->boolean('servicio_militar')->nullable()->comment('Realizo el servicio militar');
            $table->boolean('arma_lm')->nullable()->comment('Arma donde registra libreta militar');
            $table->boolean('clase_lm')->nullable()->comment('Clase donde registra libreta militar');
            $table->boolean('grado_lm')->nullable()->comment('Grado de instruccion militar');
            $table->unsignedTinyInteger('tipo_documentos_id')->comment('Identificador de tipo de documento');

            $table->foreign('tipo_documentos_id')->references('id')->on('tipo_documentos');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
        Schema::dropIfExists('documento_identidad');
    }
}
