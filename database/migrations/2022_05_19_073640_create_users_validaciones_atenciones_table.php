<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersValidacionesAtencionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users_validaciones_atenciones', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de la Validacion');
            $table->unsignedTinyInteger('user_id')->comment('Identificador de persona');
            $table->unsignedTinyInteger('validacion_id')->comment('Identificador del estado de la validacion');

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('user_id')->references('id')->on('users')->onUpdate('cascade');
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
        Schema::dropIfExists('users_validaciones_atenciones');
    }
}
