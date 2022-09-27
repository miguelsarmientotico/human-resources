<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTipoPuestoLaboralToRolInformacionDocumentoLegajosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('rol_informacion_documento_legajos', function (Blueprint $table) {
            $table->unsignedTinyInteger('tipo_puesto_laboral_id')->nullable()->comment('Identificador de la rol informacion documento legajos');
            $table->foreign('tipo_puesto_laboral_id')->references('id')->on('tipo_puesto_laborales')->onUpdate('cascade');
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
            //
        });
    }
}
