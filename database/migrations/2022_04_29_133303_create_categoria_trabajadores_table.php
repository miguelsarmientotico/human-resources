<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCategoriaTrabajadoresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('categoria_trabajadores', function (Blueprint $table) {


            $table->tinyIncrements('id')->comment('Identificador de categoria del trabajador');
            $table->string('nombre', 100)->comment("Nombre de la Categoria del trabajador");
            $table->string('descripcion', 250)->comment("Descripcion de la Categoria del trabajador");
            $table->unsignedTinyInteger('condicion_trabajador_id')->comment('Identificador de condicion de trabajador');;

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('condicion_trabajador_id')->references('id')->on('condicion_trabajadores')->onUpdate('cascade');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('categoria_trabajadores');
    }
}
