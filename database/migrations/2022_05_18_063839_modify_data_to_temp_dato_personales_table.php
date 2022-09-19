<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyDataToTempDatoPersonalesTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::table('temp_dato_personales', function (Blueprint $table) {
      $table->dropColumn('tipo_validacion_id');
      $table->dropColumn('validacion_id');
      $table->unsignedTinyInteger('info_validacion_id')->comment('Identificador de la Info Validacion');
      $table->foreign('info_validacion_id')->references('id')->on('info_validaciones')->onUpdate('cascade');
      $table->string('nacionalidad', 50)->comment("Nacionalidad de la persona");
      $table->enum('sexo', ['M', 'F'])->comment('Sexo de la persona');
      $table->date('fecha_nacimiento')->comment("Fecha de nacimiento");
      $table->string('correo_institucional', 50)->nullable()->comment("Correo institucional de la persona");
      $table->string('correo_principal', 50)->comment("Correo principal de la persona");
      $table->enum('estado_civil', ['S', 'C', 'V', 'D'])->nullable()->comment("Estado civil de la persona: Soltero, Casado, Viudo, Divorciado");
      $table->char('grupo_sanguineo', 4)->nullable()->comment("Grupo sanguineo de la persona");
      $table->string('path', 255)->nullable()->comment('ruta de almacenamiento de archivos');
    });
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::table('temp_dato_personales', function (Blueprint $table) {
      //
    });
  }
}
