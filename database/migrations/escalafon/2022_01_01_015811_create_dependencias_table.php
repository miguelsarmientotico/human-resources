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
            $table->tinyIncrements('id')->comment('Identificador de dependencia');
            $table->string('nombre', 100)->comment("nombre de la dependencia");
            $table->unsignedTinyInteger('parent_id')->comment("Identificador de parent_id de la dependencia");
            $table->foreign('parent_id')->references('id')->on('dependencias')->comment("Descripcion del tipo de dependencias");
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
        Schema::dropIfExists('dependencias');
    }
}
