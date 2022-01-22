<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddActivoBusquedaToProcesoFasesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('proceso_fases', function (Blueprint $table) {
            $table->boolean('activo_busqueda')->default(false)->comment('Permitir descarga de carnet para examen de suficiencia');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('proceso_fases', function (Blueprint $table) {
            $table->dropColumn('activo_busqueda');
        });
    }
}
