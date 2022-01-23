<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReciboConceptosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('recibo_conceptos', function (Blueprint $table) {
            $table->unsignedBigInteger('recibo_id')->comment('Identificador del recibo');
            $table->unsignedSmallInteger('concepto_monto_id')->comment('Identificador del concepto con su monto de pago');
            $table->double('monto_actual', 6, 2)->comment('Monto actual de pago');
            $table->timestamps();

            $table->foreign('recibo_id')->references('id')->on('recibos');
            $table->foreign('concepto_monto_id')->references('id')->on('concepto_montos');

            $table->unique(['recibo_id', 'concepto_monto_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('recibo_conceptos');
    }
}
