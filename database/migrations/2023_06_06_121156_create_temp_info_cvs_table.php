<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTempInfoCvsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('temp_info_cvs', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('info_validacion_id')->comment('Identificador del info validacion');
            $table->unsignedInteger('temp_cv_datos_personales_id')->comment('Identificador de la rol informacion documento legajos');
            $table->timestamps();
            $table->softDeletes();            
            $table->foreign('info_validacion_id')->references('id')->on('info_validaciones')->onUpdate('cascade');
            $table->foreign('temp_cv_datos_personales_id')->references('id')->on('temp_cv_datos_personales')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('temp_info_cvs');
    }
}
