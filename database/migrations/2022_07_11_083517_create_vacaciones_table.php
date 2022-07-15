<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVacacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vacaciones', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de la asistencia');
            $table->timestamp('fecha_inicio')->comment('fecha de inicio');
            $table->timestamp('fecha_fin')->comment('fecha fin');
            $table->unsignedInteger('dias_acumulados')->comment('dias acumulados');
            $table->unsignedTinyInteger('rol_informacion_documento_legajo_id')->comment('Identificador de la rol informacion documento legajos');

            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('rol_informacion_documento_legajo_id')->references('id')->on('rol_informacion_documento_legajos')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('vacaciones');
    }
}
