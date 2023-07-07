<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOtroJefePracticasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('otro_jefe_practicas', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('tiempo_id');
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('tiempo_id')->references('id')->on('otro_jefe_practica_tiempos')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('otro_jefe_practicas');
    }
}
