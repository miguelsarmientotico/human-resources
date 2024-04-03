<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInfoTicsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('info_tics', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('Identificador Informacion de la Validacion');
            $table->unsignedBigInteger('documento_legajo_id')->nullable()->comment('Documento del TICS');
            $table->unsignedBigInteger('persona_id')->comment('Identificador de persona');
            $table->string('denominacion', 100)->comment("denomicion del tic");
            $table->string('tipo_tics', 100)->comment("Tipo de Tics");
            $table->enum('nivel_tics', ['Basico', 'Intermedio', 'Avanzado'])->comment("Nivel de conversacion: 1: Básico, 2: Intermedio, 3:Avanzado");
            $table->boolean('certificado')->default(false)->comment("observaciones de la persona");
            $table->date('fecha_inicio')->nullable()->comment("fecha de inicio");
            $table->date('fecha_fin')->nullable()->comment("fecha de fin");
            $table->date('fecha_emision')->default(now())->comment("fecha de fin");
            $table->integer('creditos')->nullable()->comment("creditos");
            $table->integer('nro_horas')->nullable()->comment("numero de horas");
            $table->unsignedBigInteger('centro_estudio_id')->comment("observaciones de la persona");
            $table->unsignedBigInteger('pais_estudio_id')->comment("observaciones de la persona");
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('persona_id')->references('id')->on('personas')->onUpdate('cascade');
            $table->foreign('documento_legajo_id')->references('id')->on('documento_legajos')->onUpdate('cascade');     
            $table->foreign('centro_estudio_id')->references('id')->on('instituciones')->onUpdate('cascade');
            $table->foreign('pais_estudio_id')->references('id')->on('ubigeos')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('info_tics');
    }
}
