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
            $table->tinyIncrements('id');
            $table->string('nombre', 100)->comment("nombre de la dependencia");
            $table->unsignedBigInteger('dependencia_parent_id')->nullable();
            $table->foreign('dependencia_parent_id')->references('id')->on('dependencias')->comment("Descipcion del tipo Institucion");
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
