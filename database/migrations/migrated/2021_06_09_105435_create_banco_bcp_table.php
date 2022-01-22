<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBancoBcpTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('banco_bcp', function (Blueprint $table) {
            $table->id()->comment('Identificador del registro');
            $table->unsignedInteger('postulante_id')->nullable()->comment('Identificador del postulante');
            $table->unsignedBigInteger('inscripcion_id')->nullable()->comment('Identificador de la inscripción');
            $table->string('codigo_web', 8)->nullable()->comment('Código generado por el sistema');
            $table->string('apn', 200)->nullable()->comment('Apellidos y Nombres');
            $table->string('ndoc', 15)->nullable()->comment('Número de documento de identidad');
            $table->string('cui', 8)->nullable()->comment('CUI');
            $table->char('nues', 3)->nullable()->comment('Código de la escuela');
            $table->char('espe', 1)->nullable()->comment('Código de la especialidad');
            $table->unsignedTinyInteger('proceso_id')->nullable()->comment('Identificador del proceso');
            $table->year('anho')->nullable()->comment('Año del proceso');
            $table->char('esta_id', 1)->nullable()->comment('Identificador del estado');
            $table->double('monto_calculado', 6, 2)->nullable()->comment('Monto calculado de pago en el sistema');
            $table->double('monto_pagado', 6, 2)->nullable()->comment('Monto pagado por el usuario');
            $table->unsignedBigInteger('num_recibo')->nullable()->comment('Número del recibo generado');
            $table->string('nro_resolucion', 20)->nullable()->comment('Número de la resolución registrada');
            $table->dateTime('fpago')->nullable()->comment('Fecha de pago');
            $table->char('tipo_pago', 2)->nullable();
            $table->char('oper', 2)->nullable();
            $table->string('screen', 20)->nullable();
            $table->char('form_pago', 2)->nullable();
            $table->string('dscto', 5)->nullable()->default('X');
            $table->char('pension', 1)->nullable()->default('0');
            $table->date('fvencimiento')->nullable()->comment('Fecha de vencimiento del código generado');
            $table->dateTime('femision')->nullable()->comment('Fecha de emisión del código generado');
            $table->dateTime('frecepcion')->nullable()->comment('Fecha de recepción del pago');
            $table->boolean('flag')->default(false)->comment('1: generado, 2:pagado recibido, 3:boleta generada');
            $table->dateTime('fcreacion_unsapay')->nullable()->comment('Fecha de creación por unsapay');
            $table->tinyInteger('usado_unsapay')->nullable()->default(0)->comment('1: usado por unsapay, 0:sin uso por unsapay');
            //$table->timestamps();

            $table->foreign('postulante_id')->references('id')->on('postulantes');
            $table->foreign('inscripcion_id')->references('id')->on('inscripciones');
            //$table->foreign('nues')->references('nues')->on('actescu');
            $table->foreign('proceso_id')->references('id')->on('procesos');
            $table->index(["inscripcion_id", "codigo_web"]);
        });

        //DB::statement('ALTER TABLE banco_bcp CHANGE num_recibo num_recibo BIGINT(20) UNSIGNED ZEROFILL NULL DEFAULT NULL');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('banco_bcp');
    }
}
