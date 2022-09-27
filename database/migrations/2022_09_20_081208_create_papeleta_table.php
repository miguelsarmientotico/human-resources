<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePapeletaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('papeleta', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('tipo_papeleta_id')->nullable()->comment("Tipo de papeleta");
            $table->unsignedTinyInteger('rol_informacion_documento_legajo_id')->comment('Identificador del RolInformacionDocumentoLegajo');
            //area ORIGEN
            //$table->unsignedTinyInteger('dependencia_origen_id')->comment('Dependencia Origen');
            //area DESTINO
            $table->unsignedTinyInteger('dependencia_destino_id')->nullable()->comment('Dependencia Destino');
            $table->string('destino')->nullable()->comment('Destino externo');
            $table->text('asunto')->nullable()->comment('Descripcion del asunto');
            $table->text('observaciones')->nullable()->comment('Observaciones');
            $table->date('fecha')->comment('fecha');
            $table->time('hora_salida')->comment('Hora de salida');
            $table->time('hora_retorno_propuesto')->comment('Hora retorno que propuso el servidor');
            $table->time('hora_retorno')->nullable()->comment('Hora retorno');
            $table->enum('estado', ['Pendiente', 'Aceptado', 'Rechazado'])->nullable()->comment("Estado del ticket: Pendiente, Aceptado, Observado");
            $table->unsignedTinyInteger('user_id')->comment('Identificador del usuario');
            $table->unsignedTinyInteger('jefe_id')->nullable()->comment('Identificador del User Jefe Inmediato');
            $table->unsignedTinyInteger('jefe_retorno_id')->nullable()->comment('Identificador de jefe que verifica retorno');

            $table->timestamps();
            $table->foreign('tipo_papeleta_id')->references('id')->on('tipo_papeleta')->onUpdate('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onUpdate('cascade');
            $table->foreign('jefe_id')->references('id')->on('users')->onUpdate('cascade');
            $table->foreign('jefe_retorno_id')->references('id')->on('users')->onUpdate('cascade');
            $table->foreign('rol_informacion_documento_legajo_id')->references('id')->on('rol_informacion_documento_legajos')->onUpdate('cascade');
            //$table->foreign('dependencia_origen_id')->references('id')->on('dependencias')->onUpdate('cascade');
            $table->foreign('dependencia_destino_id')->references('id')->on('dependencias')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('papeleta');
    }
}
