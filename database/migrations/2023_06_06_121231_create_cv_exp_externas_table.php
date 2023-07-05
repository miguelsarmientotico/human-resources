<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCvExpExternasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cv_exp_externas', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('info_cv_id');
            $table->string('organizacion');
            $table->string('pais');
            $table->string('estado');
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
        Schema::dropIfExists('cv_exp_externas');
    }
}
