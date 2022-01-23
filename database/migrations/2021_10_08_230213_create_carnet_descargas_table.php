<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCarnetDescargasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('carnet_descargas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('inscripcion_id')->nullable()->comment('Identificador de la inscripción');
            $table->datetime('fecha_registro')->nullable();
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
        Schema::dropIfExists('carnet_descargas');
    }
}
