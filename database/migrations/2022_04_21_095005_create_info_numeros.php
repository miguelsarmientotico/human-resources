<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInfoNumeros extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('info_numeros', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de numeros telefonicos y/o celulares');
            $table->unsignedTinyInteger('persona_id')->comment('Identificador del persona');

            $table->char('numero', 15)->nullable()->comment("Numero de celular y/o telefono de la persona");
            $table->string('descripcion', 35)->nullable()->comment("Descripcion del celular y/o telefono de la persona");
            $table->boolean('estado', 35)->nullable()->comment("Estado del celular y/o telefono de la persona");

            $table->timestamps();
            $table->softDeletes();            

            $table->foreign('persona_id')->references('id')->on('personas')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('info_numeros');
    }
}
