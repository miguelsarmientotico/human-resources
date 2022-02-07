<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInfoAdicionalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('info_adicionales', function (Blueprint $table) {
            $table->tinyIncrements('id');
            $table->unsignedBigInteger('ubigeo_id');
            $table->foreign('ubigeo_id')->references('id')->on('ubigeos')->comment("Ubigeo");
            $table->string('pais_nacimiento')->comment("pais de nacimiento");
            $table->string('fecha_nacimiento')->comment("fecha de nacimiento");
            $table->string('pais_domicilio')->comment("pais domicilio");
            $table->string('direccion_domicilio')->comment("direccion domicilio");
            $table->string('referencia_domicilio')->comment("referencia domicilio");
            $table->string('referencia_ubicacion')->comment("referecia ubicacion");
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
        Schema::dropIfExists('info_adicionales');
    }
}
