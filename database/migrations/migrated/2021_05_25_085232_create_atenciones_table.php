<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAtencionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('atenciones', function (Blueprint $table) {
            $table->id()->comment('Identificador del registro');
            $table->unsignedBigInteger('inscripcion_id')->comment('Identificador de la inscripción');
            $table->unsignedBigInteger('operador_id')->comment('Identificador del operador');
            $table->timestamp('fecha_ingresado')->nullable()->comment('Fecha de registro de la atención');
            $table->timestamp('fecha_asignado')->nullable()->comment('Fecha de la asignación de la atención');
            $table->timestamp('fecha_atendido')->nullable()->comment('Fecha de atención');
            $table->char('estado', 1)->comment('1: Ingreso a bandeja, 2: Rechazado, respondio con una observacion, 3: fue aceptado *, 4: Derivado ');
            $table->string('razon', 500)->nullable()->comment('Motivo de rechazo u observación');
            $table->char('indicador', 1)->nullable()->comment('F: Cuando se le solicita que modifique Fotografia, D: Cuando se le solicita que modifique documentacion, A: Corregir ambos, O: Otros');
            $table->char('envio', 1)->default(0)->comment('1: Se envio por correo, 0: No se concreto el envio de correo, se aceptado o rechazado');
            $table->boolean('condicion')->default(true)->comment('Estado: activo o inactivo (true-false)');
            $table->string('doc_observados',250)->nullable()->comment('Array de identificadores de documentos que debe modificar');

            $table->foreign('operador_id')->references('id')->on('operadores');
            $table->foreign('inscripcion_id')->references('id')->on('inscripciones');

            $table->index(['operador_id', 'estado']);
            $table->index(['inscripcion_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('atenciones');
    }
}
