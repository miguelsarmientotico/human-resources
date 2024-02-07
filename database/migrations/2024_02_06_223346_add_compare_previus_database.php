<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddComparePreviusDatabase extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // familiares / columnas / trabajador_unsa
        Schema::table('familiares', function (Blueprint $table) {
            $table->boolean('trabajador_unsa')->default(false)->comment('es trabajador unsa?');
        });
        // temp_info_familiares / columnas / trabajador_unsa & relacion_trabajador
        Schema::table('temp_info_familiares', function (Blueprint $table) {
            $table->boolean('trabajador_unsa')->default(false)->comment('es trabajador unsa?');
            $table->string('relacion_trabajador', 40)->nullable()->comment('especifica la relacion del trabajador');
        });
        // temp_personas / columnas / resumen_ejecutivo / restricciones / temp_personas_estado_civil_check / temp_personas_sexo_check
        Schema::table('temp_personas', function (Blueprint $table) {
            $table->string('resumen_ejecutivo')->nullable()->comment('resumen ejecutivo');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
