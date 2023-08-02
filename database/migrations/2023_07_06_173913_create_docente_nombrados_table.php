<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDocenteNombradosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('docente_nombrados', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('categoria_id');
            $table->unsignedInteger('regimen_id');
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('categoria_id')->references('id')->on('docente_nombrado_categorias')->onUpdate('cascade');
            $table->foreign('regimen_id')->references('id')->on('docente_nombrado_regimenes')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('docente_nombrados');
    }
}
