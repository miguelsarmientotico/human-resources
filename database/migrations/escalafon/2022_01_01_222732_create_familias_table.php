<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFamiliasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('familias', function (Blueprint $table) {
            $table->tinyIncrements('id');
            $table->unsignedBigInteger('persona_id');
            $table->foreign('persona_id')->references('id')->on('personas')->comment("Persona Id");
            $table->unsignedBigInteger('familiar_id');
            $table->foreign('familiar_id')->references('id')->on('personas')->comment("Persona Id");
            $table->unsignedBigInteger('tipo_familiar_id');
            $table->foreign('tipo_familiar_id')->references('id')->on('tipo_familiares')->comment("Descipcion del tipo Institucion");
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
        Schema::dropIfExists('familias');
    }
}
