<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHistorialesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('historiales', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de registro historiales');
            $table>unsignedTinyInteger('tipo_periodo_id')->comment('Identificador de tipo periodo id');
            $table->date('fecha_inicio')->comment('Fecha inicio del historial');
            $table->date('fecha_fin')->comment('Fecha fin del historial');

            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('tipo_periodo_id')->references('id')->on('tipo_periodos')->comment("Tipo de periodo");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('historiales');
    }
}
