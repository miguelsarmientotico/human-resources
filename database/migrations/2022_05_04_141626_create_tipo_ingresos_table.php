<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTipoIngresosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tipo_ingresos', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de ingresos');
            $table->string('descripcion', 100)->comment("Descripcion de los Ingresos");
            $table->boolean('variable', $precision = 8, $scale = 2)->comment("Monto de los Ingresos");
            $table->decimal('monto', $precision = 8, $scale = 2)->comment("Monto de los Ingresos");

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tipo_ingresos');
    }
}
