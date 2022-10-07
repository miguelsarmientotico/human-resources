<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateValidacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('validaciones', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de la Validacion');
            $table->unsignedTinyInteger('persona_id')->comment('Identificador de persona');
            $table->unsignedTinyInteger('estado_validacion_id')->comment('Identificador del estado de la validacion');

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('persona_id')->references('id')->on('personas')->onUpdate('cascade');
            $table->foreign('estado_validacion_id')->references('id')->on('estado_validaciones')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('validaciones');
    }
}
