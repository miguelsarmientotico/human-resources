<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFormularioValidacionTiposTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('formulario_validacion_tipos', function (Blueprint $table) {
            $table->id();
            //['DATOS PERSONALES', 'CV']
            $table->string('nombre')->comment("Nombre del Formulario a validar");
            $table->string('descripcion')->comment("Descripcion del Formulario a validar");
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
        Schema::dropIfExists('formulario_validacion_tipos');
    }
}
