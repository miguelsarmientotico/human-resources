<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLeyIngresoToTipoIngresosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tipo_ingresos', function (Blueprint $table) {
          $table->unsignedTinyInteger('ley_ingreso_id')->nullable()->comment('Ley Ingreso Id');
          $table->foreign('ley_ingreso_id')->nullable()->references('id')->on('ley_ingresos')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tipo_ingresos', function (Blueprint $table) {
            //
        });
    }
}
