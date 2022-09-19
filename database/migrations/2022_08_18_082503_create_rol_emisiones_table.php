<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRolEmisionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rol_emisiones', function (Blueprint $table) {

            $table->tinyIncrements('id')->comment('Identificador del Rol Emision');
            $table->string('controlador')->comment('Controlador del Rol Emision');
            $table->unsignedTinyInteger('tipo_documento_legajo_id')->comment('Identificador de la rol informacion documento legajos');

            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('tipo_documento_legajo_id')->references('id')->on('tipo_documento_legajos')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('rol_emisiones');
    }
}
