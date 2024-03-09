<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateValidacionObservacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('validacion_observaciones', function (Blueprint $table) {
            $table->id();
            $table->string('tab_name')->comment("Observacion");
            $table->text('descripcion')->comment("Observacion");
            $table->unsignedInteger('estado_validacion_id')->comment('Identificador de la Validacion');
            $table->timestamps();
            $table->softDeletes();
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
        Schema::dropIfExists('validacion_observaciones');
    }
}
