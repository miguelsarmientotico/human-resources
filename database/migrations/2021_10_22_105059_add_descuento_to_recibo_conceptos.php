<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDescuentoToReciboConceptos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('recibo_conceptos', function (Blueprint $table) {
            $table->double('descuento',6, 2)->nullable()->comment('Descuento del concepto');
            $table->double('monto_descontado', 6, 2)->nullable()->comment('Monto calculado del monto actual x el descuento');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('recibo_conceptos', function (Blueprint $table) {
            
        });
    }
}
