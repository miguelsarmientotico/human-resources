<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTempCvExpPublicacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('temp_cv_exp_publicaciones', function (Blueprint $table) {
            //$table->unsignedInteger('tem_cv_exp_publicacione');
            $table->id();
            $table->unsignedInteger('temp_info_cv_id');
            $table->string('titulo');
            $table->string('co_autores');
            $table->string('DOI_URL');
            $table->string('tipo_publicacion');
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
        Schema::dropIfExists('temp_cv_exp_publicaciones');
    }
}
