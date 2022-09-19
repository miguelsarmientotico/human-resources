<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDocumentoEmisoresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('documento_emisores', function (Blueprint $table) {
            $table->id();
            $table->string('nombre')->comment('nombre del documento');
            $table->unsignedTinyInteger('tipo_documento_emisor_id')->comment('Identificador del tipo de documento');
            $table->unsignedTinyInteger('emisor_id')->comment('Identificador del Emisor');
            $table->timestamps();
            $table->foreign('tipo_documento_emisor_id')->references('id')->on('tipo_documento_emisores')->onUpdate('cascade');
            $table->foreign('emisor_id')->references('id')->on('emisores')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('documento_emisores');
    }
}
