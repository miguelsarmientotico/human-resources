<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddConceptoCajaToConceptoMontosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('concepto_montos', function (Blueprint $table) {
            $table->unsignedBigInteger('concepto_caja_id')->nullable(false)->default(1)->comment('Identificador del concepto de caja');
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
            $table->dropColumn('concepto_caja_id');
        });
    }
}
