<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInfoValidacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('info_validaciones', function (Blueprint $table) {

            $table->tinyIncrements('id')->comment('Identificador Informacion de la Validacion');
            $table->unsignedTinyInteger('tipo_validacion_id')->comment('Tipo de Validacion');
            $table->unsignedTinyInteger('validacion_id')->comment('Identificador de la validacion');

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('tipo_validacion_id')->references('id')->on('tipo_validaciones')->onUpdate('cascade');
            $table->foreign('validacion_id')->references('id')->on('validaciones')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('info_validaciones');
    }
}
