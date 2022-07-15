<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAsistenciasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('asistencias', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de la asistencia');
            $table->timestamp('hora_inicio')->comment('hora de inicio');
            $table->timestamp('hora_fin')->comment('hora fin');
            $table->timestamp('fecha')->comment('fecha');
            $table->enum('estado', ['tardanza', 'completa', 'incompleta'])->nullable()->comment("Estado de la asistencia: tardanza, completa, incompleta");
            $table->enum('tipo', ['biometrico', 'firma'])->nullable()->comment("Tipo de asistencia: biometrico, firma");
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
        Schema::dropIfExists('asistencias');
    }
}
