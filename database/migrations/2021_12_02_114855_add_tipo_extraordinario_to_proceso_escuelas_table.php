<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTipoExtraordinarioToProcesoEscuelasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('proceso_escuelas', function (Blueprint $table) {
            $table->char('tipo_extraordinario_id',1)->nullable()->comment('Identificador del tipo de extraordinario del proceso');

            $table->dropUnique(["proceso_id", "admision_escuela_id"]);
            $table->unique(["proceso_id", "tipo_extraordinario_id", "admision_escuela_id"]);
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
        Schema::table('proceso_escuelas', function (Blueprint $table) {
            $table->dropUnique(["proceso_id", "tipo_extraordinario_id", "admision_escuela_id"]);
            $table->dropColumn('tipo_extraordinario_id');
            $table->unique(["proceso_id", "admision_escuela_id"]);
            //$table->foreign('tipo_extraordinario_id')->references('id')->on('tipo_extraordinarios');
        });
    }
}
