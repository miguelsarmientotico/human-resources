<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInfoIdiomasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('info_idiomas', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de idiomas del personal');
            $table->unsignedTinyInteger('idioma_id')->comment('Identificador de idioma');
            $table->boolean('es_principal')->comment("el idioma es principal");
            $table->integer('nivel_conversacion')->comment("nivel de conversacion");
            $table->integer('nivel_escritura')->comment("nivel de escritura");

            $table->timestamps();
            $table->softDeletes();  

            $table->foreign('idioma_id')->references('id')->on('idiomas');          
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('info_idiomas');
    }
}
