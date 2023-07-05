<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAutoridadCargosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('autoridad_cargos', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador del cargo de autoridad');
            $table->string('descripcion', 100)->comment("Descripcion del Cargo de Autoridad");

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
        Schema::dropIfExists('autoridad_cargos');
    }
}
