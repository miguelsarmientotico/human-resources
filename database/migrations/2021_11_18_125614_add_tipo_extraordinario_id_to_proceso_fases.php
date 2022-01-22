<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTipoExtraordinarioIdToProcesoFases extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('proceso_fases', function (Blueprint $table) {
            $table->char('tipo_extraordinario_id')->nullable()->comment('Identificador del tipo de extraordinario');

            $table->foreign('tipo_extraordinario_id')->references('id')->on('tipo_extraordinarios');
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
            $table->dropColumn('tipo_extraordinario_id');
        });
    }
}
