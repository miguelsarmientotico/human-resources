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
            $table->tinyIncrements('id')->comment('Identificador de registro de documentos del legajo');
            $table->unsignedTinyInteger('archivo_id')->comment('Identificador de archivo del legajo');
            $table->unsignedTinyInteger('tipo_documento_legajo_id')->comment('Identificador de tipo documentos del legajo');
            $table->unsignedTinyInteger('rol_informacion_documento_legajo')->nullable()->comment('Identificador del rol informacion documentos del legajo');

            $table->timestamps();
            $table->softDeletes();          
            
            $table->foreign('archivo_id')->references('id')->on('archivos')->onUpdate('cascade');
            $table->foreign('tipo_documento_legajo_id')->references('id')->on('tipo_documento_legajos')->onUpdate('cascade');
            $table->foreign('rol_informacion_documento_legajo')->references('id')->on('rol_informacion_documento_legajos')->onUpdate('cascade');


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
