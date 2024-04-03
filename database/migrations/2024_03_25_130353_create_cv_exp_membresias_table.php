<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCvExpMembresiasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cv_exp_membresias', function (Blueprint $table) {
            $table->id();
            $table->string('organizacion');
            $table->string('pais');
            $table->string('estado');
            $table->string('codigo_afiliacion')->nullable();
            $table->string('anio_suscripcion')->nullable();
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
        Schema::dropIfExists('cv_exp_membresias');
    }
}
