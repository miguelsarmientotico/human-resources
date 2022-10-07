<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInfoDireccionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('info_direcciones', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de informacion adicional del personal');
            $table->unsignedTinyInteger('ubigeo_id')->comment('Identificador del ubigeo de nacimiento');
            $table->string('direccion', 250)->comment("Direccion domicilio actual");
            $table->string('referencia', 250)->comment("Referencia domicilio actual");
            $table->enum('tipo', ['N', 'U', 'D'])->comment("Tipo de informacion de direcciones: Nacimiento, Ubicación y DNI");
            $table->unsignedTinyInteger('persona_id')->comment('Identificador del persona');

            $table->timestamps();
            $table->softDeletes();            
            
            $table->foreign('ubigeo_id')->references('id')->on('ubigeos')->onUpdate('cascade');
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
        Schema::dropIfExists('info_direcciones');
    }
}
