<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAreaIdToProcesoFaseAulas extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('proceso_fase_aulas', function (Blueprint $table) {
            $table->unsignedBigInteger('area_id')->nullable()->comment('Identificador del area');

            $table->foreign('area_id')->references('id')->on('areas');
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
            $table->dropColumn('area_id');
        });
    }
}
