<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCapacidadMaximaToProcesoFaseAulas extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('proceso_fase_aulas', function (Blueprint $table) {
            $table->unsignedInteger('capacidad_maxima')->nullable()->comment('cantidad de postulantes por aula');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('proceso_fase_aulas', function (Blueprint $table) {
            $table->dropColumn('capacidad_maxima');
        });
    }
}
