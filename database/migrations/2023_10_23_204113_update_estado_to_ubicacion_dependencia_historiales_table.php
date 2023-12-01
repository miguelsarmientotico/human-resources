<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateEstadoToUbicacionDependenciaHistorialesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ubicacion_dependencia_historiales', function (Blueprint $table) {
            $table->dropColumn('estado');
        });
        Schema::table('ubicacion_dependencia_historiales', function (Blueprint $table) {
            $table->enum('estado', ['M', 'A', 'H'])->default('H');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ubicacion_dependencia_historiales', function (Blueprint $table) {
            //
        });
    }
}
