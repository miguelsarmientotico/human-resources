<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateArchivosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('archivos', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de archivos del legajo');
            $table->unsignedTinyInteger('tipo_documento_archivo_id')->comment('Identificador de tipo documento archivo del legajo');
            $table->unsignedTinyInteger('mime_id')->comment('Identificador de mime del legajo');
            $table->string('nombre')->comment("nombre del archivo");
            $table->string('descripcion')->comment("descripcion del archivo");
                       
            $table->timestamps();
            $table->softDeletes();            
            
            $table->foreign('tipo_documento_archivo_id')->references('id')->on('tipo_documento_archivos')->comment("Descipcion del tipo Institucion");
            $table->foreign('mime_id')->references('id')->on('mimes')->comment("Descripcion del tipo Institucion");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('archivos');
    }
}
