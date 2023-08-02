<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCvExpPublicacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cv_exp_publicaciones', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('info_cv_id');
            $table->string('titulo');
            $table->string('co_autores');
            $table->string('DOI_URL');
            $table->string('tipo_publicacion');
            $table->date('fecha');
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
        Schema::dropIfExists('cv_exp_publicaciones');
    }
}
