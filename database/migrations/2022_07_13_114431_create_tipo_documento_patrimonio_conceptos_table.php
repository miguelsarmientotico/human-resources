<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTipoDocumentoPatrimonioConceptosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tipo_documento_patrimonio_conceptos', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador del tipo documento patrimonio conceptos');
            $table->string('nombre')->comment('Nombre del TipoDocumentoPatrimonioConcepto');
            $table->string('abreviatura')->comment('Abreviatura del TipoDocumentoPatrimonioConcepto');
            $table->enum('flag', ['interno', 'externo'])->comment('Pertenencia del documento interno o externo de la Institucion');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tipo_documento_patrimonio_conceptos');
    }
}
