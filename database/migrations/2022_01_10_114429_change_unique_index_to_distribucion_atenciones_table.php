<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeUniqueIndexToDistribucionAtencionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('distribucion_atenciones', function (Blueprint $table) {
            $table->dropUnique(['operador_id', 'proceso_fase_id']);
            $table->unique(["operador_id", "proceso_fase_id", "tipo_extraordinario_id"]);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('distribucion_atenciones', function (Blueprint $table) {
            $table->dropUnique(['operador_id', 'proceso_fase_id', "tipo_extraordinario_id"]);
        });
    }
}
