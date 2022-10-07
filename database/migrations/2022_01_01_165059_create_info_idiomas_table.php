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
            $table->tinyIncrements('id')->comment('Identificador de registro de idiomas del personal');
            $table->unsignedTinyInteger('idioma_id')->comment('Identificador de idioma');
            $table->unsignedTinyInteger('documento_legajo_id')->nullable()->comment('Identificador de información de idioma');
            $table->unsignedTinyInteger('persona_id')->comment('Identificador de persona');

            $table->boolean('es_principal')->comment("Si el idioma es principal");
            $table->char('nivel_conversacion', 11)->comment("Nivel de conversacion: 1: Básico, 2: Intermedio, 3:Avanzado");
            $table->char('nivel_escritura', 11)->comment("Nivel de escritura: 1: Básico, 2: Intermedio, 3:Avanzado");

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('persona_id')->references('id')->on('personas')->onUpdate('cascade');
            $table->foreign('idioma_id')->references('id')->on('idiomas')->onUpdate('cascade');   
            $table->foreign('documento_legajo_id')->references('id')->on('documento_legajos')->onUpdate('cascade');     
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
