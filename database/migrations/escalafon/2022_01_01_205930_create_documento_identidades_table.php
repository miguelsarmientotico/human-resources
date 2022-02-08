<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDocumentoIdentidadesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('documento_identidades', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de documento');
            $table->unsignedTinyInteger('tipo_documento_id')->comment("Identificador de tipo documento");
            $table->string('numero_documento')->comment("numero del documento");
            $table->string('servicio_militar')->nullable()->comment("hizo servicio militar");
            $table->string('arma_militar')->nullable()->comment("arma donde pertenecio");
            $table->string('clase_militar')->nullable()->comment("clase militar");
            $table->string('grado_militar')->nullable()->comment("grado militar");

            $table->timestamps();
            $table->softDeletes();            

            $table->foreign('tipo_documento_id')->references('id')->on('tipo_documentos')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('documento_identidades');
    }
}
