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
            $table->tinyIncrements('id');
            $table->unsignedBigInteger('tipo_licencia_id');
            $table->foreign('tipo_licencia_id')->references('id')->on('tipo_licencias')->comment("licencias");
            $table->timestamps();
            $table->softDeletes();            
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
