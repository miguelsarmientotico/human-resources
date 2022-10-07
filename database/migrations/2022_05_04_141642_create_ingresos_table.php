<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIngresosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ingresos', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de ingresos');
            $table->string('descripcion', 100)->comment("Descripcion de los Ingresos");
            $table->decimal('monto', $precision = 8, $scale = 2)->comment("Monto de los Ingresos");
            $table->unsignedTinyInteger('tipo_ingreso_id')->comment('Identificador de id de grado');
            $table->unsignedTinyInteger('ley_ingreso_id')->comment('Identificador de persona');
            
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('tipo_ingreso_id')->references('id')->on('tipo_ingresos')->onUpdate('cascade');
            $table->foreign('ley_ingreso_id')->references('id')->on('ley_ingresos')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ingresos');
    }
}
