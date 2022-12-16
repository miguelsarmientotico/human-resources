<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTempInfoGradoEstudiosTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('temp_info_grado_estudios', function (Blueprint $table) {
      $table->tinyIncrements('id')->comment('Identificador Informacion de la Validacion');
      $table->unsignedTinyInteger('info_validacion_id')->comment('Identificador de la Info Validacion');
      $table->string('observaciones', 50)->comment("Nacionalidad de la persona");
      $table->string('estado', 10)->comment("Nacionalidad de la persona");
      $table->unsignedTinyInteger('grado_id')->comment('Identificador de id de grado');
      $table->unsignedTinyInteger('persona_id')->comment('Identificador de persona');
      $table->string('escuela_grado', 100)->comment("Descripcion de la escuela del grado obtenido");
      $table->unsignedTinyInteger('institucion_id')->comment('Identificador de id de institución');
      $table->date('fecha_obtencion')->comment("Fecha de la Obtención del Grado de Estudios");
      $table->boolean('validado_sunedu')->comment("Grado de Estudios validado por SUNEDU");
      $table->unsignedTinyInteger('documento_legajo_id')->nullable()->comment('Identificador de estudios');
      $table->bigInteger('temp_persona_id')->comment('Identificador del temporal persona');
      $table->timestamps();
      $table->softDeletes();
      $table->foreign('persona_id')->references('id')->on('personas')->onUpdate('cascade');
      $table->foreign('grado_id')->references('id')->on('grado_academicos')->onUpdate('cascade');
      $table->foreign('institucion_id')->references('id')->on('instituciones')->onUpdate('cascade');
      $table->foreign('documento_legajo_id')->references('id')->on('documento_legajos')->onUpdate('cascade');
      $table->foreign('info_validacion_id')->references('id')->on('info_validaciones')->onUpdate('cascade');
      $table->foreign('temp_persona_id')->references('id')->on('temp_personas')->onUpdate('cascade');
    });
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::dropIfExists('temp_info_grado_estudios');
  }
}
