<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInfoDiscapacidadesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('info_discapacidades', function (Blueprint $table) {
            $table->tinyIncrements('id');
            $table->unsignedBigInteger('tipo_discapacidad_id');
            $table->foreign('tipo_discapacidad_id')->references('id')->on('tipo_discapacidades')->comment("Tipo discapacidades");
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
        Schema::dropIfExists('info_discapacidades');
    }
}
