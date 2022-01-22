<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCronogramasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cronogramas', function (Blueprint $table) {
            $table->unsignedSmallInteger('id')->primary()->comment('Identificador del registro'); // proceso_fase_id
            $table->dateTime('finicio')->comment('Fecha de inicio del cronograma');
            $table->dateTime('fcierre')->comment('Fecha de cierre del cronograma');
            $table->dateTime('fentrenamiento')->nullable()->comment('Fecha del entrenamiento del examen virtual');
            $table->dateTime('fexamen_1')->comment('Primera fecha de examen');
            $table->dateTime('fexamen_2')->nullable()->comment('Segunda fecha de examen');
            $table->dateTime('fexamen_3')->nullable()->comment('Tercera fecha de examen');
            $table->dateTime('fexamen_4')->nullable()->comment('Cuarta fecha de examen');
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
        Schema::dropIfExists('cronogramas');
    }
}
