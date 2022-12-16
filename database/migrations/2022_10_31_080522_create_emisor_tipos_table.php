<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmisorTiposTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('emisor_tipos', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('usuario_id')->comment('Identificador de la rol informacion documento legajos');
            $table->string('nombre')->comment('nombre del tipo de documento');
            $table->string('descripcion')->comment('nombre del controlador');
            $table->timestamps();
            $table->softDeletes();            
            $table->foreign('usuario_id')->references('id')->on('users')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('emisor_tipos');
    }
}
