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
            $table->timestamp('fecha_inicio')->comment('fecha de inicio');
            $table->timestamp('fecha_fin')->comment('fecha fin');
            $table->unsignedInteger('dias_laborados')->comment('Dias Laborados');
            $table->enum('estado', ['aceptado', 'observado'])->nullable()->comment("Estado de la asistencia: tardanza, completa, incompleta");
            $table->unsignedTinyInteger('user_id')->comment('Identificador del usuario');
            $table->unsignedTinyInteger('rol_informacion_documento_legajo_id')->comment('Identificador del RolInformacionDocumentoLegajos');

            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('user_id')->references('id')->on('users')->onUpdate('cascade');
            $table->foreign('rol_informacion_documento_legajo_id')->references('id')->on('rol_informacion_documento_legajos')->onUpdate('cascade');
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
