<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInfoMedicaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('info_medica', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de registro de datos medicos');
            $table->unsignedTinyInteger('persona_id')->comment('Identificador del persona');
            $table->unsignedTinyInteger('documento_legajo_id')->nullable()->comment('Identificador de información de idioma');

            $table->string('descripcion_examen', 250)->nullable()->comment("Descripcion del examen medico");
            $table->date('fecha_examen')->nullable()->comment("Fecha del examen medico");
            $table->date('fecha_inicio_descanso')->nullable()->comment("Fecha inicio del examen medico");
            $table->date('fecha_fin_descanso')->nullable()->comment("Fecha fin del examen medico");
            $table->integer('horas_descanso')->nullable()->comment("horas del descanso medico");

            $table->timestamps();
            $table->softDeletes();   

            $table->foreign('persona_id')->references('id')->on('personas')->onUpdate('cascade');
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
        Schema::dropIfExists('info_medica');
    }
}
