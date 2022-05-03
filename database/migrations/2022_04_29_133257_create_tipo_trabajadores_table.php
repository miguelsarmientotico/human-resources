<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTipoTrabajadoresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tipo_trabajadores', function (Blueprint $table) {

            $table->tinyIncrements('id')->comment('Identificador de tipo de trabajadores');
            $table->string('nombre', 100)->comment("nombre del tipo de trabajador");
            $table->string('descripcion', 250)->comment("descripcion del tipo de trabajador");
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
        Schema::dropIfExists('tipo_trabajadores');
    }
}
