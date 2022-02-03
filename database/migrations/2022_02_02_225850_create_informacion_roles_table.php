<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInformacionRolesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('informacion_roles', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 20)->comment("Codigo del rol");
            $table->integer('estado', 20)->comment("Estado del rol");
            $table->string('vinculo_laboral')->comment("Vinculo Laboral");
            $table->string('duracion_semanal_actividades')->comment("Duracion semanal de actividades");
            $table->string('categoria')->comment("categoria");
            $table->string('observacion')->comment("Observacion");
            $table->foreign('cargo_laboral_id')->references('id')->on('cargo_laborales')->comment("id del cargo lavboral");
            $table->foreign('estudio_id')->references('id')->on('estudios')->comment("Id de detalles sobre su estudio");
            $table->foreign('historial_id')->references('id')->on('historiales')->comment("Id del historial");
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
        Schema::dropIfExists('informacion_roles');
    }
}
