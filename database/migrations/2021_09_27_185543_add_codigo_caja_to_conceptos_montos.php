<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCodigoCajaToConceptosMontos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('concepto_montos', function (Blueprint $table) {
            $table->string('codigo_caja',5)->nullable()->comment('Codigo de caja del concepto');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('concepto_montos', function (Blueprint $table) {
            $table->dropColumn('codigo_caja');
        });
    }
}
