<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLeyIngresosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::create('ley_ingresos', function (Blueprint $table) {
        $table->tinyIncrements('id')->comment('Identificador de la Ley de Ingreso');
        $table->string('descripcion',20)->comment('Fecha inicio del historial');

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
        Schema::dropIfExists('ley_ingresos');
    }
}
