<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNivelToDocumentoPatrimonioConceptosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('documento_patrimonio_conceptos', function (Blueprint $table) {
            $table->integer('nivel')->nullable()->comment('nivel jerarquico del documento en la institucion');
            $table->unsignedTinyInteger('tipo_documento_patrimonio_concepto_id')->nullable()->comment('Tipo de Documento que representa la Norma');
            
            $table->foreign('tipo_documento_patrimonio_concepto_id')->references('id')->on('tipo_documento_patrimonio_conceptos')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('documento_patrimonio_conceptos', function (Blueprint $table) {
            //
        });
    }
}
