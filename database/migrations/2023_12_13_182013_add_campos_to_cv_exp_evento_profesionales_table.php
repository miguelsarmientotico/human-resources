<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCamposToCvExpEventoProfesionalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cv_exp_evento_profesionales', function (Blueprint $table) {
            $table->string('financiamiento')->comment('Financiamiento');
            $table->string('denominacion_convenio')->comment('denominacion_convenio');
            $table->string('institucion')->comment('institucion');
            $table->string('finalidad')->comment('finalidad');
            $table->string('resolucion')->comment('resolucion');
            $table->string('duracion')->comment('duracion');
            $table->enum('participacion', ['ponente', 'asistente', 'organizador'])->comment('Financiamiento');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cv_exp_evento_profesionales', function (Blueprint $table) {
            //
        });
    }
}
