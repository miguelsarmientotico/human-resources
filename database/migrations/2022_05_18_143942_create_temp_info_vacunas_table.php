<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTempInfoVacunasTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('temp_info_vacunas', function (Blueprint $table) {
      $table->tinyIncrements('id')->comment('Identificador Informacion de la Validacion');
      $table->unsignedTinyInteger('info_validacion_id')->comment('Identificador de la Info Validacion');
      $table->string('observaciones', 50)->comment("Nacionalidad de la persona");
      $table->string('estado', 10)->comment("Nacionalidad de la persona");
      $table->unsignedTinyInteger('tipo_vacuna_id')->comment("Identificador de tipo de vacuna");
      $table->unsignedTinyInteger('persona_id')->comment('Identificador del persona');
      $table->unsignedTinyInteger('documento_legajo_id')->nullable()->comment('Identificador de información de la vacunas');
      $table->date('fecha_vacuna')->nullable()->comment("Fecha de aplicacion de la vacuna");
      $table->char('numero_dosis', 3)->nullable()->comment("Numero de dosis de la vacuna");
      $table->char('fabricante_lote', 50)->nullable()->comment("Fabricante y numero de lote de la vacuna");
      $table->string('lugar_direccion', 250)->nullable()->comment("Direccion donde se aplico la vacuna");
      $table->bigInteger('temp_persona_id')->comment('Identificador del temporal persona');
      $table->timestamps();
      $table->softDeletes();            
      $table->foreign('tipo_vacuna_id')->references('id')->on('tipo_vacunas')->onUpdate('cascade');
      $table->foreign('persona_id')->references('id')->on('personas')->onUpdate('cascade');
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
    Schema::dropIfExists('temp_info_vacunas');
  }
}
