<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTipoProcedenciaToTipoExtraordinariosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tipo_extraordinarios', function (Blueprint $table) {
            $table->char('tipo_procedencia',1)->nullable()->comment('Tipo de procedencia del extraordinario');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tipo_extraordinarios', function (Blueprint $table) {
            $table->dropColumn('tipo_procedencia');
        });
    }
}
