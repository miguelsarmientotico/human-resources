<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDocumentoDemosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('documento_demos', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('user_id')->comment('Identificador del usuario que emite el documento');
            $table->unsignedInteger('emisor_id')->comment('Identificador de la Persona Destino ');
            $table->unsignedInteger('archivo_id')->comment('Identificador del Archivo Subido ');
            $table->string('observacion')->nullable()->comment('Observacion');
            $table->timestamps();
            $table->softDeletes();            
            $table->foreign('user_id')->references('id')->on('users')->onUpdate('cascade');
            $table->foreign('emisor_id')->references('id')->on('personas')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('documento_demos');
    }
}
