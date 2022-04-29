<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCondicionTrabajadoresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('condicion_trabajadores', function (Blueprint $table) {

            $table->tinyIncrements('id')->comment('Identificador de condicion del trabajador');
            $table->string('nombre', 100)->comment("Nombre de la condicion del trabajador");
            $table->string('descripcion', 250)->comment("Descripcion de la condicion del trabajador");
            $table->unsignedTinyInteger('tipo_trabajador_id')->comment('Identificador de tipo de trabajador');;

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('tipo_trabajador_id')->references('id')->on('tipo_trabajadores')->onUpdate('cascade');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('condicion_trabajadores');
    }
}
