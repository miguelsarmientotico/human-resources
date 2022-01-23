<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInscripcionCarnetsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inscripcion_carnets', function (Blueprint $table) {
            //$table->id();
            $table->unsignedBigInteger('inscripcion_id')->nullable()->comment('Identificador de la inscripción');
            $table->string('codigo', 10)->nullable();
            $table->unsignedInteger('cod_pabellon')->nullable();
            $table->string('aula', 10)->nullable()->comment('aula o seccion');
            $table->string('puerta_ingreso', 10)->nullable()->comment('puerta de ingreso al aula');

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
        Schema::dropIfExists('inscripcion_carnets');
    }
}
