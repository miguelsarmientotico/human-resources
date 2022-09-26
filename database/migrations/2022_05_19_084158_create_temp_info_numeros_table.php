<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTempInfoNumerosTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('temp_info_numeros', function (Blueprint $table) {
      $table->tinyIncrements('id')->comment('Identificador Temporal Informacion de la Numeros');
      $table->unsignedTinyInteger('info_validacion_id')->comment('Identificador de la Info Validacion');
      $table->string('observaciones', 50)->comment("Nacionalidad de la persona");
      $table->string('estado', 10)->comment("Nacionalidad de la persona");
      $table->unsignedTinyInteger('persona_id')->comment('Identificador de la Persona');
      $table->char('numero', 15)->nullable()->comment("Numero de celular y/o telefono de la persona");
      $table->string('descripcion', 35)->nullable()->comment("Descripcion del celular y/o telefono de la persona");
      $table->boolean('estado_numero', 35)->nullable()->comment("Estado del celular y/o telefono de la persona");
      $table->bigInteger('temp_persona_id')->comment('Identificador del temporal persona');
      $table->timestamps();
      $table->softDeletes();
      $table->foreign('persona_id')->references('id')->on('personas')->onUpdate('cascade');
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
    Schema::dropIfExists('temp_info_numeros');
  }
}
