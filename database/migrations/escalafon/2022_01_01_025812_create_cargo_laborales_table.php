<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCargoLaboralesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cargo_laborales', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador del cargo laboral del personal');
            $table->unsignedTinyInteger('dependencia_id')->comment('Identificador de dependencias');
            $table->string('nombre')->comment('nombre del cargo');

            $table->timestamps();
            $table->softDeletes();            

            $table->foreign('dependencia_id')->references('id')->on('dependencias');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cargo_laborales');
    }
}
