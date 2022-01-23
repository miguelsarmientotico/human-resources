<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTipoExtraordinarioIdToDistribucionAtencionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('distribucion_atenciones', function (Blueprint $table) {
            $table->char('tipo_extraordinario_id', 1)->nullable();$table->foreign('tipo_extraordinario_id')->references('id')->on('tipo_extraordinarios');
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
            $table->dropColumn('tipo_extraordinario_id');
        });
    }
}
