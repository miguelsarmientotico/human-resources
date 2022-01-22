<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DistribucionAtenciones extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('distribucion_atenciones', function (Blueprint $table) {
            $table->unsignedBigInteger('operador_id')->comment('Identificador del operador');
            $table->unsignedSmallInteger('proceso_fase_id')->comment('Identificador del proceso fase');
            $table->integer('por_atender')->default(0)->comment('Cantidad de atenciones sin atender');
            $table->integer('total')->default(0)->comment('Cantidad de expedientes asignados');
            $table->boolean('atendiendo')->default(true)->comment('estado de atencion del operador, true o false');
            $table->timestamp('last_assigned_at')->nullable()->comment('Fecha de la ultima asignación');

            $table->foreign('operador_id')->references('id')->on('operadores');
            $table->foreign('proceso_fase_id')->references('id')->on('proceso_fases');

            $table->unique(["operador_id", "proceso_fase_id"]);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('distribucion_atenciones');
    }
}