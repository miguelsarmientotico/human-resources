<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddActivoConfToProcesFasesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('proceso_fases', function (Blueprint $table) {
            $table->boolean('activo_conf')->default(false)->comment('Permitir confirmación de turno en Ceprunsa');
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
            $table->dropColumn('activo_conf');
        });
    }
}
