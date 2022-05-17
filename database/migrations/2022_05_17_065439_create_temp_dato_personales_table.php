<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTempDatoPersonalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('temp_dato_personales', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de la Validacion');
            $table->unsignedTinyInteger('validacion_id')->comment('Identificador de la Validacion');
            $table->string('observaciones', 200)->comment("Observacion");
            $table->boolean('estado')->comment("Estado del temp dato personal");
            $table->unsignedTinyInteger('tipo_validacion_id')->comment('Tipo de Validacion');
            $table->string('nombres', 50)->comment("Nombres");
            $table->string('apellido_paterno', 50)->comment("Apellido Paterno");
            $table->string('apellido_materno', 50)->comment("Apellido Materno");

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('validacion_id')->references('id')->on('validaciones')->onUpdate('cascade');
            $table->foreign('tipo_validacion_id')->references('id')->on('tipo_validaciones')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('temp_dato_personales');
    }
}
