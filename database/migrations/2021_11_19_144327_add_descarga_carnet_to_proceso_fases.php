<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDescargaCarnetToProcesoFases extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('proceso_fases', function (Blueprint $table) {
            $table->boolean('descargar_carnet')->default(true)->comment('Permitir descarga de carnet para examen de admisión');
            $table->boolean('descargar_carnet_suficiencia')->default(true)->comment('Permitir descarga de carnet para examen de suficiencia');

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
            $table->dropColumn('descargar_carnet');
            $table->dropColumn('descargar_carnet_suficiencia');
        });
    }
}
