<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDocumentoLegajosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('documento_legajos', function (Blueprint $table) {
            $table->tinyIncrements('id');
            $table->unsignedBigInteger('archivo_id');
            $table->foreign('archivo_id')->references('id')->on('archivos')->comment("Descipcion del tipo Institucion");
            $table->unsignedBigInteger('tipo_documento_legajo_id');
            $table->foreign('tipo_documento_legajo_id')->references('id')->on('tipo_documento_legajos')->comment("Descipcion del tipo Institucion");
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
        Schema::dropIfExists('documento_legajos');
    }
}
