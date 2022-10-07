<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTempInfoIdiomasTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('temp_info_idiomas', function (Blueprint $table) {
      $table->tinyIncrements('id')->comment('Identificador Informacion de la Validacion');
      $table->unsignedTinyInteger('info_validacion_id')->comment('Identificador de la Info Validacion');
      $table->string('observaciones', 50)->comment("Nacionalidad de la persona");
      $table->string('estado', 10)->comment("Nacionalidad de la persona");
      $table->unsignedTinyInteger('idioma_id')->comment('Identificador de idioma');
      $table->unsignedTinyInteger('documento_legajo_id')->nullable()->comment('Identificador de información de idioma');
      $table->unsignedTinyInteger('persona_id')->comment('Identificador de persona');
      $table->boolean('es_principal')->comment("Si el idioma es principal");
      $table->char('nivel_conversacion', 11)->comment("Nivel de conversacion: 1: Básico, 2: Intermedio, 3:Avanzado");
      $table->char('nivel_escritura', 11)->comment("Nivel de escritura: 1: Básico, 2: Intermedio, 3:Avanzado");
      $table->bigInteger('temp_persona_id')->comment('Identificador del temporal persona');
      $table->timestamps();
      $table->softDeletes();
      $table->foreign('persona_id')->references('id')->on('personas')->onUpdate('cascade');
      $table->foreign('idioma_id')->references('id')->on('idiomas')->onUpdate('cascade');   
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
    Schema::dropIfExists('temp_info_idiomas');
  }
}
