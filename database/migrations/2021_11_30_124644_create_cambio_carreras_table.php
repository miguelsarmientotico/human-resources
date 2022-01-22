<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCambioCarrerasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cambio_carreras', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('inscripcion_id')->nullable()->comment('Identificador de la inscripción del postulante');
            $table->char('nues_anterior', 3)->comment('Código de escuela en la que estaba');
            $table->char('espe_anterior', 2)->nullable();
            $table->unsignedSmallInteger('inst_anterior')->nullable();
            $table->char('nues_nueva', 3)->comment('Código de escuela a la que quiere cambiarse');
            $table->char('espe_nueva', 2)->nullable()->comment('Especialidad a la que se quiere cambiar');
            $table->unsignedSmallInteger('inst_nuevo')->nullable()->comment('Instrumento que tocara');
            $table->unsignedBigInteger('recibo_id')->nullable()->comment('Identificador del recibo generado para el cambio');
            $table->timestamp('fecha_cambio')->nullable();
            $table->timestamps();
            $table->unsignedBigInteger('operador_id')->comment('Identificador del operador que realizo este cambio');
            $table->boolean('estado')->default(true);

            $table->foreign('operador_id')->references('id')->on('operadores');
            $table->foreign('inscripcion_id')->references('id')->on('inscripciones');

            $table->index(['inscripcion_id']);
            $table->index(['operador_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cambio_carreras');
    }
}
