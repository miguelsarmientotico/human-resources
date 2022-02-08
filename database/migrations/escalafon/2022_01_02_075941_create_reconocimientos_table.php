<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReconocimientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reconocimientos', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de los reconocimientos del personal');            
            $table->unsignedTinyInteger('tipo_reconocimiento_id')->comment('Identificador de informacion de tipos de reconocimiento del personal');
            $table->integer('tiempo_efectivo')->comment('tiempo efectivo laboral');

            $table->timestamps();
            $table->softDeletes();            

            $table->foreign('tipo_reconocimiento_id')->references('id')->on('tipo_reconocimientos')->comment("Descipcion del tipo Reconocimiento");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('reconocimientos');
    }
}
