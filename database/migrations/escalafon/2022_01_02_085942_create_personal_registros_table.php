<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePersonalRegistrosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('personal_registros', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de registro de personal');
            $table->unsignedTinyInteger('persona_id')->comment('Identificador de persona');
            $table->unsignedTinyInteger('estudio_id')->nullable()->comment('Identificador de estudios');
            $table->unsignedTinyInteger('info_discapacidad_id')->nullable()->comment('Identificador de discapacidades');
            $table->unsignedTinyInteger('info_idioma_id')->nullable()->comment('Identificador de idiomas');
            $table->string('path', 255)->comment('ruta de almacenamiento de archivos');

            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('persona_id')->references('id')->on('personas')->onUpdate('cascade');
            $table->foreign('estudio_id')->references('id')->on('personas')->onUpdate('cascade');
            $table->foreign('info_discapacidad_id')->references('id')->on('info_discapacidades')->onUpdate('cascade');
            $table->foreign('info_idioma_id')->references('id')->on('info_idiomas')->onUpdate('cascade');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('personal_registros');
    }
}
