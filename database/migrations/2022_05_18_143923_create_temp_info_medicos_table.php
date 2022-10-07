<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTempInfoMedicosTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('temp_info_medicos', function (Blueprint $table) {
      $table->tinyIncrements('id')->comment('Identificador Informacion de la Validacion');
      $table->unsignedTinyInteger('info_validacion_id')->comment('Identificador de la Info Validacion');
      $table->string('observaciones', 50)->comment("Nacionalidad de la persona");
      $table->string('estado', 10)->comment("Nacionalidad de la persona");
      $table->unsignedTinyInteger('persona_id')->comment('Identificador del persona');
      $table->unsignedTinyInteger('documento_legajo_id')->nullable()->comment('Identificador de información de idioma');
      $table->string('descripcion_examen', 250)->nullable()->comment("Descripcion del examen medico");
      $table->date('fecha_examen')->nullable()->comment("Fecha del examen medico");
      $table->date('fecha_inicio_descanso')->nullable()->comment("Fecha inicio del examen medico");
      $table->date('fecha_fin_descanso')->nullable()->comment("Fecha fin del examen medico");
      $table->integer('horas_descanso')->nullable()->comment("horas del descanso medico");
      $table->bigInteger('temp_persona_id')->comment('Identificador del temporal persona');
      $table->timestamps();
      $table->softDeletes();   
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
    Schema::dropIfExists('temp_info_medicos');
  }
}
