<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFechaEmisionToTempInfoTicsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('temp_info_tics', function (Blueprint $table) {
            $table->date('fecha_inicio')->nullable()->change()->comment("fecha de inicio");
            $table->date('fecha_fin')->nullable()->change()->comment("fecha de fin");
            $table->date('fecha_emision')->default(now())->comment("fecha de fin");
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
