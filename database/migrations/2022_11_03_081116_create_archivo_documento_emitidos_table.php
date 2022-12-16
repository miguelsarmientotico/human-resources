<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateArchivoDocumentoEmitidosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('archivo_documento_emitidos', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('emisor_id')->comment('Identificador de la rol informacion documento legajos');
            $table->unsignedInteger('receptor_id')->nullable()->comment('Identificador de la rol informacion documento legajos');
            $table->unsignedInteger('info_documento_emitido_id')->comment('Identificador de la rol informacion documento legajos');
            $table->unsignedInteger('archivo_id')->comment('Identificador de la rol informacion documento legajos');
            $table->timestamps();
            $table->softDeletes();            
            $table->foreign('emisor_id')->references('id')->on('users')->onUpdate('cascade');
            $table->foreign('receptor_id')->nullable()->references('id')->on('users')->onUpdate('cascade');
            $table->foreign('info_documento_emitido_id')->references('id')->on('info_documento_emitidos')->onUpdate('cascade');
            $table->foreign('archivo_id')->references('id')->on('archivos')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('archivo_documento_emitidos');
    }
}
