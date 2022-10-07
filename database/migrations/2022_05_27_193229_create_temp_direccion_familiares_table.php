<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTempDireccionFamiliaresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('temp_direccion_familiares', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de informacion adicional del personal');
            $table->unsignedTinyInteger('ubigeo_id')->comment('Identificador del ubigeo de nacimiento');
            $table->string('direccion', 250)->comment("Direccion domicilio actual");
            $table->string('referencia', 250)->comment("Referencia domicilio actual");
            $table->enum('tipo', ['N', 'U', 'D'])->comment("Tipo de informacion de direcciones: Nacimiento, Ubicación y DNI");
            $table->unsignedTinyInteger('temp_persona_familiar_id')->comment('Identificador del persona familiar');

            $table->timestamps();
            $table->softDeletes();            
            
            $table->foreign('ubigeo_id')->references('id')->on('ubigeos')->onUpdate('cascade');
            $table->foreign('temp_persona_familiar_id')->references('id')->on('temp_persona_familiares')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('temp_direccion_familiares');
    }
}
