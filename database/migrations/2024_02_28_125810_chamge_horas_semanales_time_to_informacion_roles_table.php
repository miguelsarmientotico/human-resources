<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChamgeHorasSemanalesTimeToInformacionRolesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('informacion_roles', function (Blueprint $table) {
            $table->dropColumn('horas_semanales');
        });
        Schema::table('informacion_roles', function (Blueprint $table) {
            $table->time('horas_semanales')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('informacion_roles', function (Blueprint $table) {
            //
        });
    }
}
