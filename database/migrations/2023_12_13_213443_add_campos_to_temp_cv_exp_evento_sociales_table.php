<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCamposToTempCvExpEventoSocialesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('temp_cv_exp_evento_sociales', function (Blueprint $table) {
            $table->string('linea_investigacion')->nullable()->comment();
            $table->boolean('docente_investigador')->default(false)->comment();
            $table->boolean('docente_renacyt')->default(false)->comment();
            $table->string('codigo_registro')->nullable()->comment();
            $table->string('nivel')->nullable()->comment();

            $table->boolean('asesor_tesis')->default(false)->comment();
            $table->boolean('proyecto_investigacion')->default(false)->comment();
            $table->boolean('produccion_cientifica')->default(false)->comment();
            $table->boolean('registro_propiedad_intelectual')->default(false)->comment();
            $table->boolean('patente_producto')->default(false)->comment();

            $table->string('universidad')->nullable()->comment();
            $table->string('titulo')->nullable()->comment();
            $table->string('tesista')->nullable()->comment();
            $table->string('linea_academica_profesional')->nullable()->comment();
            $table->string('tipo_programa')->nullable()->comment();
            $table->string('fecha_aceptacion')->nullable()->comment();
            
            $table->string('area_investigacion')->nullable()->comment();
            //$table->string('titulo')->nullable()->comment();
            $table->string('investigador_principal')->nullable()->comment();
            $table->string('otros_investigador')->nullable()->comment();
            $table->string('entidad_financia')->nullable()->comment();
            $table->string('fecha_inicio')->nullable()->comment();
            $table->string('fecha_fin')->nullable()->comment();

            $table->string('tipo_produccion')->nullable()->comment();
            //$table->string('titulo')->nullable()->comment();
            $table->string('primer_autor_editor')->nullable()->comment();
            $table->string('fecha_publicacion')->nullable()->comment();
            $table->string('editorial')->nullable()->comment();

            $table->string('tipo_propiedad_intelectual')->nullable()->comment();
            //$table->string('estado')->nullable()->comment();
            $table->string('titulo_propiedad_intelectual')->nullable()->comment();
            //$table->string('tipo_participacion')->nullable()->comment();
            $table->string('pais_registro')->nullable()->comment();

            $table->string('tipo_desarrollo')->nullable()->comment();
            //$table->string('estado')->nullable()->comment();
            $table->string('denominacion')->nullable()->comment();
            //$table->string('tipo_participacion')->nullable()->comment();
            //$table->string('pais_registro')->nullable()->comment();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('temp_cv_exp_evento_sociales', function (Blueprint $table) {
            //
        });
    }
}
