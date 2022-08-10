<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ResetAsistenciasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::dropIfExists('asistencias');
        Schema::create('asistencias', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de la asistencia');
            $table->time('hora_inicio')->comment('hora de inicio');
            $table->time('hora_fin')->nullable()->comment('hora fin');
            $table->date('fecha')->comment('fecha');
            $table->enum('estado', ['Tardanza', 'Completa', 'Incompleta', 'Completa-Tardanza', 'Incompleta-Tardanza'])->comment('Estado');
            $table->enum('tipo', ['Biometrico','Firma'])->comment('tipo');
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
