<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDocenteExtraordinariosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('docente_extraordinarios', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('modalidad_id');
            $table->unsignedInteger('tiempo_id');
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('modalidad_id')->references('id')->on('docente_extraordinario_modalidades')->onUpdate('cascade');
            $table->foreign('tiempo_id')->references('id')->on('docente_extraordinario_tiempos')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('docente_extraordinarios');
    }
}
