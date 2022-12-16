<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class SetHoraInicioToAsistencias extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
     {
        Schema::table('asistencias', function (Blueprint $table) {
            $table->dropColumn('hora_inicio');
        });
        Schema::table('asistencias', function (Blueprint $table) {
            $table->time('hora_inicio')->after('id')->nullable()->comment('hora inicio');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('asistencias', function (Blueprint $table) {
            $table->dropColumn('hora_inicio');
            $table->time('hora_inicio')->comment('hora inicio');
        });
    }
}
