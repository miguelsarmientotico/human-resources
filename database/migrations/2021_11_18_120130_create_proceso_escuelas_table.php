<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProcesoEscuelasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('proceso_escuelas', function (Blueprint $table) {
            $table->unsignedTinyInteger('proceso_id');
            $table->unsignedSmallInteger('admision_escuela_id');
            $table->boolean('estado')->default(false);

            $table->foreign('proceso_id')->references('id')->on('procesos');
            $table->foreign('admision_escuela_id')->references('id')->on('admision_escuelas');

            $table->unique(["proceso_id", "admision_escuela_id"]);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('proceso_escuelas');
    }
}
