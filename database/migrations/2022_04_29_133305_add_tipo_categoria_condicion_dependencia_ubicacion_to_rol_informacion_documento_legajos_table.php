<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTipoCategoriaCondicionDependenciaUbicacionToRolInformacionDocumentoLegajosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      \DB::statement("ALTER TABLE rol_informacion_documento_legajos ALTER COLUMN rol_id DROP NOT NULL");
        Schema::table('rol_informacion_documento_legajos', function (Blueprint $table) {

          //$table->unsignedTinyInteger('rol_id')->nullable()->change()->comment('Identificador del rol del usuario');
          $table->unsignedTinyInteger('tipo_trabajador_id')->nullable()->comment('Tipo de Trabajador Id');
          $table->foreign('tipo_trabajador_id')->nullable()->references('id')->on('tipo_trabajadores')->onUpdate('cascade');
          $table->unsignedTinyInteger('condicion_trabajador_id')->nullable()->comment('Condicion de Trabajador Id');
          $table->foreign('condicion_trabajador_id')->nullable()->references('id')->on('condicion_trabajadores')->onUpdate('cascade');
          $table->unsignedTinyInteger('categoría_trabajador_id')->nullable()->comment('Categoria de Trabajador Id');
          $table->foreign('categoría_trabajador_id')->nullable()->references('id')->on('categoria_trabajadores')->onUpdate('cascade');
          $table->unsignedTinyInteger('dependencia_id')->nullable()->comment('Dependencia de Trabajador Id');
          $table->foreign('dependencia_id')->nullable()->references('id')->on('dependencias')->onUpdate('cascade');
          $table->unsignedTinyInteger('ubicacion_id')->nullable()->comment('Ubicacion Fisica');
          $table->foreign('ubicacion_id')->nullable()->references('id')->on('ubicaciones')->onUpdate('cascade');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('rol_informacion_documento_legajos', function (Blueprint $table) {
          $table->dropColumn('ubicacion_id');
          $table->dropColumn('dependencia_id');
          $table->dropColumn('categoría_trabajador_id');
          $table->dropColumn('condicion_trabajador_id');
          $table->dropColumn('tipo_trabajador_id');
        });
    }
}
