<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUserIdToVerificaciones extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::dropIfExists('verificaciones');
        Schema::create('verificaciones', function (Blueprint $table) {
            $table->id();
            $table->timestamp('fecha_hora')->comment('Fecha y hora que se registra');
            $table->enum('estado', ['Presente','Ausente'])->comment('tipo');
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
        Schema::table('verificaciones', function (Blueprint $table) {
            $table->dropColumn('user_id');
        });
    }
}
