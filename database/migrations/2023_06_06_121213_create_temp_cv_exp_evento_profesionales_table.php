<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTempCvExpEventoProfesionalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('temp_cv_exp_evento_profesionales', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('temp_info_cv_id');
            $table->string('tipo_actividad');
            $table->string('tipo_participacion');
            $table->date('fecha');
            $table->unsignedInteger('archivo_id');
            $table->timestamps();
            $table->softDeletes();            
            $table->foreign('temp_info_cv_id')->references('id')->on('temp_info_cvs')->onUpdate('cascade');
            $table->foreign('archivo_id')->references('id')->on('archivos')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('temp_cv_exp_evento_profesionales');
    }
}
