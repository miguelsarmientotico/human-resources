<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeFormularioToValidacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('validaciones', function (Blueprint $table) {
            $table->unsignedInteger('formulario_validacion_tipo_id')->nullable()->comment('Identificador de la Validacion');
            $table->foreign('formulario_validacion_tipo_id')->references('id')->on('formulario_validacion_tipos')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('validaciones', function (Blueprint $table) {
            //
        });
    }
}
