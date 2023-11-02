<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEstadoToUbicacionDependenciaHistorialesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ubicacion_dependencia_historiales', function (Blueprint $table) {
            $table->boolean('es_principal')->default(false)->nullable();
            $table->boolean('es_actual')->default(false)->nullable();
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
