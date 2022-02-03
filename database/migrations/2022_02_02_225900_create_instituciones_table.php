<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInstitucionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('instituciones', function (Blueprint $table) {
            $table->id();
            $table->string('descripcion', 100)->comment("Descipcion del tipo Institucion");
            $table->foreign('tipo_institucion_id')->references('id')->on('tipo_instituciones')->comment("Descipcion del tipo Institucion");
            $table->foreign('ubigeo')->references('id')->on('ubigeos')->comment("Ubicacion de la Institucion");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('instituciones');
    }
}
