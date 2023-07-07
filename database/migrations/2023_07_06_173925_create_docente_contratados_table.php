<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDocenteContratadosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('docente_contratados', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('modalidad_id');
            $table->unsignedInteger('clasificacion_id');
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('modalidad_id')->references('id')->on('docente_contratado_modalidades')->onUpdate('cascade');
            $table->foreign('clasificacion_id')->references('id')->on('docente_contratado_clasificaciones')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('docente_contratados');
    }
}
