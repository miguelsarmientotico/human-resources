<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDependenciasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dependencias', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de dependencias');
            $table->string('nombre', 100)->comment("nombre de la dependencia");
            $table->unsignedBigInteger('dependencia_parent_id')->comment("nombre de la dependencia");

            $table->timestamps();
            $table->softDeletes();       
            
            // $table->foreign('dependencia_parent_id')->references('id')->on('dependencias')->comment("Descripcion del tipo de dependencias");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('dependencias');
    }
}
