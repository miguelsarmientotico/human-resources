<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTipoPuestoLaboralesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tipo_puesto_laborales', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador del tipo de puesto laboral');
            $table->string('nombre', 50)->comment("Nombre del tipo de puesto laboral");
            $table->string('descripcion', 50)->comment("Descripción del tipo de puesto laboral");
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
        Schema::dropIfExists('tipo_puesto_laborales');
    }
}
