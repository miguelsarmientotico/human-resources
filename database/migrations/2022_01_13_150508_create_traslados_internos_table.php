<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTrasladosInternosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('traslados_internos', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de registro');
            $table->unsignedBigInteger('inscripcion_id')->nullable()->comment('Identificador de la inscripción del postulante');
            $table->char('nues_anterior', 3)->comment('Código de escuela en la que estaba');
            $table->char('espe_anterior', 2)->nullable();
            $table->char('nues_nueva', 3)->comment('Código de escuela a la que quiere cambiarse');
            $table->char('espe_nueva', 2)->nullable()->comment('Especialidad a la que se quiere cambiar');
            $table->timestamps();

            $table->foreign('inscripcion_id')->references('id')->on('inscripciones');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('traslados_internos');
    }
}
