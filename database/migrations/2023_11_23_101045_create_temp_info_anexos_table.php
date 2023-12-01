<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTempInfoAnexosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('temp_info_anexos', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador Informacion de la Validacion');
            $table->unsignedTinyInteger('info_validacion_id')->nullable()->comment('Identificador de la Info Validacion');
            $table->string('observaciones', 50)->nullable()->comment("Nacionalidad de la persona");
            $table->string('estado', 10)->default('ND')->comment("Nacionalidad de la persona");
            $table->unsignedTinyInteger('documento_cv_id')->nullable()->comment('Documento CV');
            $table->unsignedTinyInteger('documento_fotografia_id')->nullable()->comment('documento fotografia');
            $table->unsignedTinyInteger('documento_partida_id')->nullable()->comment('documento partida');
            $table->unsignedTinyInteger('persona_id')->comment('Identificador de persona');
            $table->bigInteger('temp_persona_id')->comment('Identificador del temporal persona');
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('persona_id')->references('id')->on('personas')->onUpdate('cascade');
            $table->foreign('documento_cv_id')->references('id')->on('documento_legajos')->onUpdate('cascade');
            $table->foreign('documento_fotografia_id')->references('id')->on('documento_legajos')->onUpdate('cascade');
            $table->foreign('documento_partida_id')->references('id')->on('documento_legajos')->onUpdate('cascade');
            $table->foreign('info_validacion_id')->references('id')->on('info_validaciones')->onUpdate('cascade');
            $table->foreign('temp_persona_id')->references('id')->on('temp_personas')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('temp_info_anexos');
    }
}
