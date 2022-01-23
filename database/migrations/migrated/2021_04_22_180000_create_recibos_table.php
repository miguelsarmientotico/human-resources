<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRecibosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('recibos', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('Identificador del registro');
            $table->unsignedBigInteger('inscripcion_id')->nullable()->comment('Identificador de la inscripción');
            $table->string('nro_resolucion', 20)->nullable()->comment('Número de resolución');
            $table->double('monto_calculado', 6, 2)->comment('Monto calculador de las lineas del recibo');
            $table->double('monto_pagado', 6, 2)->nullable()->comment('Monto pagado por el usuario');
            $table->date('fecha_pagado')->nullable()->comment('Fecha de pago');
            $table->string('cajero', 20)->nullable()->comment('Nombre del cajero');
            $table->double('descuento',6, 2)->nullable()->comment('Descuento del recibo');
            //$table->unsignedSmallInteger('cuenta_id')->nullable();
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
        Schema::dropIfExists('recibos');
    }
}
