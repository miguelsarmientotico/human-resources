<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeFieldsToEstadoValidacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('estado_validaciones', function (Blueprint $table) {
            $table->dropColumn('nombre');
            $table->dropColumn('descripcion');
            $table->enum('tipo_estado', ['NUEVO', 'PRIMERA ATENCION', 'OBSERVADO', 'CORREGIDO', 'FINALIZADO', 'MODIFICADO'])->default('NUEVO');
            $table->unsignedInteger('validacion_id')->comment('Identificador de la Validacion');
            $table->foreign('validacion_id')->references('id')->on('validaciones')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('estado_validaciones', function (Blueprint $table) {
            //
        });
    }
}
