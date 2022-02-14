<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePersonalRegistrosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('personal_registros', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de registro de personal');
            $table->unsignedTinyInteger('persona_id')->comment('Identificador de persona');

            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('persona_id')->references('id')->on('personas')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('personal_registros');
    }
}
