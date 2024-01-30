<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTempInfoTicsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */

    public function up()
    {
      Schema::create('temp_info_tics', function (Blueprint $table) {
        $table->tinyIncrements('id')->comment('Identificador Informacion de la Validacion');
        $table->string('observaciones', 100)->comment("observaciones de la persona");
        $table->string('estado', 10)->comment("Nacionalidad de la persona");
        $table->unsignedTinyInteger('info_validacion_id')->comment('Identificador de la Info Validacion');
        $table->unsignedTinyInteger('documento_legajo_id')->nullable()->comment('Documento del TICS');
        $table->unsignedTinyInteger('persona_id')->comment('Identificador de persona');
        $table->unsignedTinyInteger('temp_persona_id')->comment('Identificador del temporal persona');
        $table->string('denominacion', 100)->comment("denomicion del tic");
        $table->string('tipo_tics', 100)->comment("Tipo de Tics");
        $table->enum('nivel_tics', ['Basico', 'Intermedio', 'Avanzado'])->comment("Nivel de conversacion: 1: Básico, 2: Intermedio, 3:Avanzado");
        $table->boolean('certificado')->default(false)->comment("observaciones de la persona");
        
        $table->timestamps();
        $table->softDeletes();

        $table->foreign('persona_id')->references('id')->on('personas')->onUpdate('cascade');
        $table->foreign('documento_legajo_id')->references('id')->on('documento_legajos')->onUpdate('cascade');     
        $table->foreign('info_validacion_id')->references('id')->on('info_validaciones')->onUpdate('cascade');
        $table->foreign('temp_persona_id')->references('id')->on('temp_personas')->onUpdate('cascade');

        $table->unsignedTinyInteger('centro_estudio_id')->comment("observaciones de la persona");
        $table->unsignedTinyInteger('pais_estudio_id')->comment("observaciones de la persona");
        $table->foreign('centro_estudio_id')->references('id')->on('instituciones')->onUpdate('cascade');
        $table->foreign('pais_estudio_id')->references('id')->on('ubigeos')->onUpdate('cascade');

        $table->integer('creditos')->comment("creditos");
        $table->integer('nro_horas')->comment("nro de horas");
        $table->date('fecha_inicio')->comment("fecha de inicio");
        $table->date('fecha_fin')->comment("fecha de fin");
      });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('temp_info_tics');
    }
}
