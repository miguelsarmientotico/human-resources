<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInfoAnexosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('info_anexos', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('Identificador Informacion de la Validacion');
            $table->unsignedBigInteger('documento_cv_id')->nullable()->comment('Documento CV');
            $table->unsignedBigInteger('documento_fotografia_id')->nullable()->comment('documento fotografia');
            $table->unsignedBigInteger('documento_partida_id')->nullable()->comment('documento partida');
            $table->unsignedBigInteger('persona_id')->comment('Identificador de persona');
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('persona_id')->references('id')->on('personas')->onUpdate('cascade');
            $table->foreign('documento_cv_id')->references('id')->on('documento_legajos')->onUpdate('cascade');
            $table->foreign('documento_fotografia_id')->references('id')->on('documento_legajos')->onUpdate('cascade');
            $table->foreign('documento_partida_id')->references('id')->on('documento_legajos')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('info_anexos');
    }
}
