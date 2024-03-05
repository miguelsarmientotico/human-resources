<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeNullableCreditosToTempInfoTicsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('temp_info_tics', function (Blueprint $table) {
            $table->integer('creditos')->nullable()->change()->comment("creditos");
            $table->integer('nro_horas')->nullable()->change()->comment("numero de horas");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('temp_info_tics', function (Blueprint $table) {
            //
        });
    }
}
