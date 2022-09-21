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
            $table->enum('tipo', ['Oficial', 'Particular', 'Essalud', 'Capacitacion', 'Gremial'])->nullable()->comment("Tipo de permiso");
            $table->unsignedTinyInteger('rol_informacion_documento_legajo_id')->comment('Identificador del RolInformacionDocumentoLegajos');
            //area ORIGEN
            $table->unsignedTinyInteger('dependencia_origen_id')->comment('Dependencia Origen');
            //area DESTINO
            $table->unsignedTinyInteger('dependencia_destino_id')->comment('Dependencia Destino');
            $table->string('asunto', 255)->nullable()->comment('Descripcion del asunto');
            $table->string('observaciones', 255)->nullable()->comment('Observaciones');
            $table->date('fecha')->comment('fecha');
            $table->time('hora_salida')->comment('Hora de salida');
            $table->time('hora_retorno')->comment('Hora retorno');
            $table->enum('estado', ['Pendiente', 'Aceptado', 'Observado'])->nullable()->comment("Estado del ticket: Pendiente, Aceptado, Observado");
            $table->unsignedTinyInteger('user_id')->comment('Identificador del usuario');
            $table->unsignedTinyInteger('jefe_id')->comment('Identificador del User Jefe Inmediato');
            $table->unsignedTinyInteger('ocad_id')->comment('Identificador del Servodpr OCAD');

            $table->timestamps();
            $table->foreign('user_id')->references('id')->on('users')->onUpdate('cascade');
            $table->foreign('jefe_id')->references('id')->on('users')->onUpdate('cascade');
            $table->foreign('ocad_id')->references('id')->on('users')->onUpdate('cascade');
            $table->foreign('rol_informacion_documento_legajo_id')->references('id')->on('rol_informacion_documento_legajos')->onUpdate('cascade');
            $table->foreign('dependencia_origen_id')->references('id')->on('dependencias')->onUpdate('cascade');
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
