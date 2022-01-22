<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTipoExtraordinarioIdToProcesoFaseAulasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('proceso_fase_aulas', function (Blueprint $table) {
            $table->char('tipo_extraordinario_id',1)->nullable()->comment('Identificador del tipo de extraordinario del proceso_fase');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('proceso_fase_aulas', function (Blueprint $table) {
            $table->dropColumn('tipo_extraordinario_id');
        });
    }
}
