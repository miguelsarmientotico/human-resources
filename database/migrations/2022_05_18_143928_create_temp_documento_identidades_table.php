<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTempDocumentoIdentidadesTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('temp_documento_identidades', function (Blueprint $table) {
      $table->tinyIncrements('id')->comment('Identificador Informacion de la Validacion');
      $table->unsignedTinyInteger('info_validacion_id')->comment('Identificador de la Info Validacion');
      $table->string('observaciones', 50)->comment("Nacionalidad de la persona");
      $table->string('estado', 10)->comment("Nacionalidad de la persona");
      $table->unsignedTinyInteger('tipo_documento_id')->comment("Identificador de tipo de documento");
      $table->unsignedTinyInteger('documento_legajo_id')->nullable()->comment("Identificador de documento legajo");
      $table->string('numero_documento', 15)->nullable()->comment("Numero del documento");
      $table->boolean('servicio_militar')->nullable()->default(false)->comment("Si realizo servicio militar");
      $table->string('arma_militar', 50)->nullable()->comment("Arma militar que maneja");
      $table->string('clase_militar', 50)->nullable()->comment("Clase militar a la que pertenece");
      $table->string('grado_militar', 50)->nullable()->comment("Grado militar obtenido");
      $table->unsignedTinyInteger('persona_id')->comment('Identificador del persona');
      $table->date('fecha_vencimiento')->nullable()->comment("Fecha de vencimiento del documento");
      $table->boolean('es_principal')->comment("Es el documento principal");
      $table->char('categoria_licencia', 15)->nullable()->comment("categoria de la licencia de conducir");
      $table->bigInteger('temp_persona_id')->comment('Identificador del temporal persona');
      $table->timestamps();
      $table->softDeletes();            
      $table->foreign('tipo_documento_id')->references('id')->on('tipo_documentos')->onUpdate('cascade');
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
    Schema::dropIfExists('temp_documento_identidades');
  }
}
