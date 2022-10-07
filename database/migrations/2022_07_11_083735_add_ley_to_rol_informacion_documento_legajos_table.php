<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLeyToRolInformacionDocumentoLegajosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('rol_informacion_documento_legajos', function (Blueprint $table) {
            $table->unsignedInteger('meses_trabajados')->nullable()->comment("meses trabajados");
            $table->timestamp('fecha_inicio_acumulado')->nullable()->comment('fecha');
            $table->unsignedTinyInteger('ley_id')->nullable()->comment("Ley perteneciente");
            $table->foreign('ley_id')->references('id')->on('documento_patrimonio_conceptos')->onUpdate('cascade');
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
