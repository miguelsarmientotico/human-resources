<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJustificacion extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('justificacion', function (Blueprint $table) {
            $table->id();
            $table->string('descripcion', 255)->nullable()->comment('Descripcion del motivo');
            $table->unsignedTinyInteger('asistencia_id')->comment('Identificador de asistencia');
            $table->unsignedTinyInteger('documento_legajos_id')->nullable()->comment('Identificador de documento legajos');
            $table->timestamps();

            $table->foreign('asistencia_id')->references('id')->on('asistencias')->onUpdate('cascade');
            $table->foreign('documento_legajos_id')->references('id')->on('documento_legajos')->onUpdate('cascade');
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('justificacion');
    }
}
