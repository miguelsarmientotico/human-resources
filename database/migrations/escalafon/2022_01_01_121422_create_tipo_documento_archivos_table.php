<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTipoDocumentoArchivosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tipo_documento_archivos', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de tipos documento de archivos del legajo');
            $table->string('nombre_tipo_documento_archivo')->comment("nombre del tipo de archivo");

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
        Schema::dropIfExists('tipo_documento_archivos');
    }
}
