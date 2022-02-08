<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEstudiosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('estudios', function (Blueprint $table) {
            $table->tinyIncrements('id');
            $table->unsignedBigInteger('grado_id');
            $table->foreign('grado_id')->references('id')->on('grados')->comment("Descipcion del tipo Institucion");
            $table->unsignedBigInteger('institucion_id');
            $table->foreign('institucion_id')->references('id')->on('instituciones')->comment("Descipcion del tipo Institucion");
            $table->date('fecha_obtencion')->comment("Fecha de la Obtencion del Grado de Estudios");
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
        Schema::dropIfExists('estudios');
    }
}
