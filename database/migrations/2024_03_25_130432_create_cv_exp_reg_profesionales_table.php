<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCvExpRegProfesionalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cv_exp_reg_profesionales', function (Blueprint $table) {
            $table->id();
            $table->string('organizacion');
            $table->string('nro_registro');
            $table->string('estado');
            $table->string('colegio_profesional')->nullable();
            $table->string('codigo_colegio')->nullable();
            $table->unsignedBigInteger('archivo_id');
            $table->unsignedBigInteger('persona_id');
            $table->timestamps();
            $table->softDeletes();            
            $table->foreign('persona_id')->references('id')->on('personas')->onUpdate('cascade');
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
        Schema::dropIfExists('cv_exp_reg_profesionales');
    }
}
