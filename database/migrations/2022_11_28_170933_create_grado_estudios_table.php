<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGradoEstudiosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('grado_estudios', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de registro de estudios');
            $table->unsignedTinyInteger('grado_id')->comment('Identificador de id de grado academicos');
            $table->unsignedTinyInteger('persona_id')->comment('Identificador de persona');
            
            $table->string('escuela_grado', 100)->comment("Descripcion de la escuela del grado obtenido");
            $table->unsignedTinyInteger('institucion_id')->comment('Identificador de id de institución');
            $table->date('fecha_obtencion')->comment("Fecha de la Obtención del Grado de Estudios");
            $table->boolean('validado_sunedu')->comment("Grado de Estudios validado por SUNEDU");
            $table->unsignedTinyInteger('documento_legajo_id')->nullable()->comment('Identificador de estudios');

            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('persona_id')->references('id')->on('personas')->onUpdate('cascade');
            $table->foreign('grado_id')->references('id')->on('grado_academicos')->onUpdate('cascade');
            $table->foreign('institucion_id')->references('id')->on('instituciones')->onUpdate('cascade');
            $table->foreign('documento_legajo_id')->references('id')->on('documento_legajos')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('grado_estudios');
    }
}
