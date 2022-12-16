<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInfoDocumentoEmitidosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('info_documento_emitidos', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('emisor_tipo_id')->comment('Identificador de la rol informacion documento legajos');
            $table->unsignedInteger('tipo_documento_emitido_id')->comment('Identificador de la rol informacion documento legajos');
            $table->timestamps();
            $table->softDeletes();            
            $table->foreign('emisor_tipo_id')->references('id')->on('emisor_tipos')->onUpdate('cascade');
            $table->foreign('tipo_documento_emitido_id')->references('id')->on('tipo_documento_emitidos')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('info_documento_emitidos');
    }
}
