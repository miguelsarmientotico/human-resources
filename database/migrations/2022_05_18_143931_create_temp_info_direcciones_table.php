<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTempInfoDireccionesTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('temp_info_direcciones', function (Blueprint $table) {
      $table->tinyIncrements('id')->comment('Identificador Informacion de la Validacion');
      $table->unsignedTinyInteger('info_validacion_id')->comment('Identificador de la Info Validacion');
      $table->string('observaciones', 50)->comment("Nacionalidad de la persona");
      $table->string('estado', 10)->comment("Nacionalidad de la persona");
      $table->unsignedTinyInteger('ubigeo_id')->comment('Identificador del ubigeo de nacimiento');
      $table->string('direccion', 250)->comment("Direccion domicilio actual");
      $table->string('referencia', 250)->comment("Referencia domicilio actual");
      $table->enum('tipo', ['N', 'U', 'D'])->comment("Tipo de informacion de direcciones: Nacimiento, Ubicación y DNI");
      $table->unsignedTinyInteger('persona_id')->comment('Identificador del persona');
      $table->bigInteger('temp_persona_id')->comment('Identificador del temporal persona');
      $table->timestamps();
      $table->softDeletes();            
      $table->foreign('ubigeo_id')->references('id')->on('ubigeos')->onUpdate('cascade');
      $table->foreign('persona_id')->references('id')->on('personas')->onUpdate('cascade');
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
    Schema::dropIfExists('temp_info_direcciones');
  }
}
