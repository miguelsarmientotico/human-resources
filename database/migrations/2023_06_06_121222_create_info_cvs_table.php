<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInfoCvsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('info_cvs', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('persona_id')->comment('Identificador del info validacion');
            $table->unsignedInteger('cv_datos_personales_id')->comment('Identificador de la rol informacion documento legajos');
            $table->timestamps();
            $table->softDeletes();            
            $table->foreign('persona_id')->references('id')->on('personas')->onUpdate('cascade');
            $table->foreign('cv_datos_personales_id')->references('id')->on('cv_datos_personales')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('info_cvs');
    }
}
