<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeIncrementToInfoValidacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('info_validaciones', function (Blueprint $table) {
            $table->bigIncrements('id')->change();
            //ALTER SEQUENCE info_validaciones_id_seq AS BIGINT;
//ALTER SEQUENCE info_validaciones_id_seq RESTART WITH 32768;
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('info_validaciones', function (Blueprint $table) {
            $table->tinyIncrements('id')->change();
        });
    }
}
