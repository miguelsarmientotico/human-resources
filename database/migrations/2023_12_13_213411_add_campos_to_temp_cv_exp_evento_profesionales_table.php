<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCamposToTempCvExpEventoProfesionalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('temp_cv_exp_evento_profesionales', function (Blueprint $table) {
            $table->string('financiamiento')->nullable()->comment('Financiamiento');
            $table->string('denominacion_convenio')->nullable()->comment('denominacion_convenio');
            $table->string('institucion')->nullable()->comment('institucion');
            $table->string('finalidad')->nullable()->comment('finalidad');
            $table->string('resolucion')->nullable()->comment('resolucion');
            $table->string('duracion')->nullable()->comment('duracion');
            $table->enum('participacion', ['ponente', 'asistente', 'organizador'])->nullable()->comment('Financiamiento');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('temp_cv_exp_evento_profesionales', function (Blueprint $table) {
            //
        });
    }
}
