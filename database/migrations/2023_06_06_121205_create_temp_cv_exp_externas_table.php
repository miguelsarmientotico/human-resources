<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTempCvExpExternasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('temp_cv_exp_externas', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('temp_info_cv_id');
            $table->string('organizacion');
            $table->string('pais');
            $table->string('estado');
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
        Schema::dropIfExists('temp_cv_exp_externas');
    }
}
