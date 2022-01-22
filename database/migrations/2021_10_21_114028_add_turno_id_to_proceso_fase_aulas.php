<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTurnoIdToProcesoFaseAulas extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('proceso_fase_aulas', function (Blueprint $table) {
            $table->unsignedBigInteger('turno_id')->nullable()->comment('Identificador del turno');

            $table->foreign('turno_id')->references('id')->on('turnos');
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
            $table->dropColumn('turno_id');
        });
    }
}
