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
            $table->id();
            $table->foreign('info_reconocimiento_id')->references('id')->on('reconocimientos')->comment("Descipcion del tipo Institucion");
            $table->foreign('info_licencia_id')->references('id')->on('info_licencias')->comment("Descipcion del tipo Institucion");
            $table->foreign('info_discapacidad_id')->references('id')->on('info_discapacidades')->comment("Descipcion del tipo Institucion");
            $table->foreign('info_idioma_id')->references('id')->on('info_idiomas')->comment("Descipcion del tipo Institucion");
            $table->timestamps();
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
