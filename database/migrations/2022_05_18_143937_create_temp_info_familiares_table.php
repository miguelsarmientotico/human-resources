<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTempInfoFamiliaresTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('temp_info_familiares', function (Blueprint $table) {
      $table->tinyIncrements('id')->comment('Identificador Informacion de la Validacion');
      $table->unsignedTinyInteger('info_validacion_id')->comment('Identificador de la Info Validacion');
      $table->string('observaciones', 50)->comment("Nacionalidad de la persona");
      $table->string('estado', 10)->comment("Nacionalidad de la persona");
      $table->unsignedTinyInteger('titular_persona_id')->comment('Identificador de titular persona');
      $table->unsignedTinyInteger('familiar_persona_id')->comment('Identificador del familiar de la persona');
      $table->unsignedTinyInteger('tipo_familiar_id')->comment('Identificador de tipo de vínculo familiar');
      $table->bigInteger('temp_persona_id')->comment('Identificador del temporal persona');
      $table->timestamps();
      $table->softDeletes();    
      $table->foreign('titular_persona_id')->references('id')->on('personas')->onUpdate('cascade');
      $table->foreign('familiar_persona_id')->references('id')->on('temp_persona_familiares')->onUpdate('cascade');
      $table->foreign('tipo_familiar_id')->references('id')->on('tipo_familiares')->onUpdate('cascade');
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
    Schema::dropIfExists('temp_info_familiares');
  }
}
