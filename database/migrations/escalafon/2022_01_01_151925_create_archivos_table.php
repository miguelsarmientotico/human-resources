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
            $table->tinyIncrements('id');
            $table->string('nombre')->comment("nombre del archivo");
            $table->string('descripcion')->comment("descripcion del archivo");
            $table->unsignedBigInteger('tipo_documento_archivo_id');
            $table->foreign('tipo_documento_archivo_id')->references('id')->on('tipo_documento_archivos')->comment("Descipcion del tipo Institucion");
            $table->unsignedBigInteger('mime_id');
            $table->foreign('mime_id')->references('id')->on('mimes')->comment("Descipcion del tipo Institucion");
            $table->string('enlace')->comment("descripcion del archivo");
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
        Schema::dropIfExists('archivos');
    }
}
