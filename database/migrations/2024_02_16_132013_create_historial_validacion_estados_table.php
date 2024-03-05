<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHistorialValidacionEstadosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('historial_validacion_estados', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('validacion_id')->comment('Identificador de la Validacion');
            $table->text('observaciones')->comment("Observacion");
            $table->unsignedTinyInteger('estado_validacion_id')->comment('Identificador de la Validacion');

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('validacion_id')->references('id')->on('validaciones')->onUpdate('cascade');
            $table->foreign('estado_validacion_id')->references('id')->on('estado_validaciones')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('historial_validacion_estados');
    }
}
