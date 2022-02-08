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
            $table->tinyIncrements('id')->comment('Identificador de informacion adicional del personal');
            $table->unsignedTinyInteger('ubigeo_id')->comment('Identificador del ubigeo');

            $table->string('pais_nacimiento')->nullable()->comment("Pais de nacimiento");
            $table->string('fecha_nacimiento')->nullable()->comment("fecha de nacimiento");
            $table->string('pais_domicilio')->nullable()->comment("pais domicilio actual");
            $table->string('direccion_domicilio')->nullable()->comment("direccion domicilio actual");
            $table->string('referencia_domicilio')->nullable()->comment("referencia domicilio actual");
            $table->string('referencia_ubicacion')->nullable()->comment("referecia ubicacion dni");

            $table->timestamps();
            $table->softDeletes();            
            
            $table->foreign('ubigeo_id')->references('id')->on('ubigeos');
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
