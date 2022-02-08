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
            $table->tinyIncrements('id')->comment('Identificador de registro de información de roles');
            $table->string('codigo', 20)->comment("Codigo del rol");
            $table->string('estado', 20)->comment("Estado del rol");
            $table->string('vinculo_laboral')->comment("Vinculo Laboral");
            $table->string('duracion_semanal_actividades')->comment("Duracion semanal de actividades");
            $table->string('categoria')->comment("Categoria");
            $table->string('observacion')->comment("Observacion");
            $table>unsignedTinyInteger('cargo_laboral_id')->comment('Identificador de carga laboral');
            $table>unsignedTinyInteger('estudio_id')->comment('Identificador de estudios');
            $table>unsignedTinyInteger('historial_id')->comment('Identificador de historial');

            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('cargo_laboral_id')->references('id')->on('cargo_laborales')->onUpdate('cascade');
            $table->foreign('estudio_id')->references('id')->on('estudios')->onUpdate('cascade');
            $table->foreign('historial_id')->references('id')->on('historiales')->onUpdate('cascade');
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
