<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHistorialUsuariosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('historial_usuarios', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador del historial_usuarios');
            $table->unsignedTinyInteger('user_id')->comment('Identificador del usuario');
            $table->string('nombre_tabla', 255)->comment('Nombre de la Tabla');
            $table->string('statement', 255)->comment('Statement');
            $table->unsignedTinyInteger('tabla_id')->comment('Id en tabla');
            $table->string('descripcion', 255)->comment('Descripcion del historial');

            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('user_id')->references('id')->on('users')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('historial_usuarios');
    }
}
