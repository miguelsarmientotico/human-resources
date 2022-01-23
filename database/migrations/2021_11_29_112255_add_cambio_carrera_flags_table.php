<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCambioCarreraFlagsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('proceso_fases', function (Blueprint $table) {
            $table->boolean('cambio_carrera')->default(false)->comment('Permitir descarga de carnet para examen de suficiencia');
            $table->char('tipo_cambio_carrera')->nullable()->comment('1: Dentro de la misma área excluyendo suficiencia, 
            2: Dentro de la misma área incluyendo suficiencia, 3: Fuera de la misma área excluyendo suficiencia, 
            4: Fuera de la misma área incluyendo suficiencia ');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('proceso_fases', function (Blueprint $table) {
            $table->dropColumn('cambio_carrera');
            $table->dropColumn('tipo_cambio_carrera');
        });
    }
}
