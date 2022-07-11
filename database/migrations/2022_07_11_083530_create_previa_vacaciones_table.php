<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePreviaVacacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('previa_vacaciones', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de la asistencia');
            $table->time('fecha_inicio')->comment('fecha de inicio');
            $table->time('fecha_fin')->comment('fecha fin');
            $table->unsignedTinyInteger('user_id')->comment('Identificador del usuario');
            $table->unsignedTinyInteger('informacion_rol_id')->comment('Identificador de la informacion rol');

            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('user_id')->references('id')->on('users')->onUpdate('cascade');
            $table->foreign('informacion_rol_id')->references('id')->on('informacion_roles')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('previa_vacaciones');
    }
}
