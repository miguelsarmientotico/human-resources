<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTempCvDatosPersonalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('temp_cv_datos_personales', function (Blueprint $table) {
            $table->id();
            $table->string('nombres_apellidos');
            $table->string('dni');
            $table->string('direccion_real');
            $table->string('direccion_dni');
            $table->string('correo_institucional');
            $table->string('correo_personal');
            $table->string('celular');
            $table->string('codigo_docente');
            $table->string('nacionalidad');
            $table->date('anio_ingreso');
            $table->string('regimen');
            $table->string('categoria');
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
        Schema::dropIfExists('temp_cv_datos_personales');
    }
}
