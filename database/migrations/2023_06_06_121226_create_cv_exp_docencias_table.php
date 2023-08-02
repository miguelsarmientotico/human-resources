<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCvExpDocenciasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cv_exp_docencias', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('info_cv_id');
            $table->string('institucion');
            $table->string('regimen_dedicacion');
            $table->string('categoria_docente');
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            $table->unsignedInteger('archivo_id');
            $table->timestamps();
            $table->softDeletes();            
            $table->foreign('info_cv_id')->references('id')->on('info_cvs')->onUpdate('cascade');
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
        Schema::dropIfExists('cv_exp_docencias');
    }
}
