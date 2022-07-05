<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDocumentoPatrimonioConceptosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('documento_patrimonio_conceptos', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de registro de rol de documentos legajos');
            $table->string('descripcion', 255)->comment('descripcion del documento al que hace referencia al concepto');
            $table->string('enlace_documento', 255)->nullable()->comment('Enlace del Documento');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('documento_patrimonio_conceptos');
    }
}
