<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTipoProcedenciaToProcesoFases extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('proceso_fases', function (Blueprint $table) {
            $table->enum('tipo_procedencia', ['1', '2', '3'])->default('1')->comment('1:universidades en general, 2:universidades lisenciadas, 3:universidades no lícenciadas');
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
            $table->dropColumn('tipo_procedencia');
        });
    }
}
