<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdministrativoNombradosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('administrativo_nombrados', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('ingreso_id');
            $table->unsignedInteger('grupo_ocupacional_id');
            $table->unsignedInteger('nivel_remunerativo_id');
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('ingreso_id')->references('id')->on('administrativo_nombrado_ingresos')->onUpdate('cascade');
            $table->foreign('grupo_ocupacional_id')->references('id')->on('administrativo_nombrado_grupo_ocupacionales')->onUpdate('cascade');
            $table->foreign('nivel_remunerativo_id')->references('id')->on('administrativo_nombrado_nivel_remunerativos')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('administrativo_nombrados');
    }
}
