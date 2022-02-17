<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInfoLicenciasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('info_licencias', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de registro de licencias del personal');
            $table->unsignedTinyInteger('tipo_licencia_id')->comment('Identificador de tipo de licencia del personal');

            $table->timestamps();
            $table->softDeletes();        

            $table->foreign('tipo_licencia_id')->references('id')->on('tipo_licencias')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('info_licencias');
    }
}
