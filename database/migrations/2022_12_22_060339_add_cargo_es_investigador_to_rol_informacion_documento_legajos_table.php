<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCargoEsInvestigadorToRolInformacionDocumentoLegajosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('rol_informacion_documento_legajos', function (Blueprint $table) {
            $table->enum('es_investigador', ['SI','NO'])->default('NO')->comment('id del tipo de dependencia');
            $table->unsignedInteger('autoridad_cargo_id')->nullable()->comment('id del tipo de dependencia');
            $table->foreign('autoridad_cargo_id')->references('id')->on('autoridad_cargos')->onUpdate('cascade');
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
