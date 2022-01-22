<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSolicitudesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('solicitudes', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de solicitud');
            $table->unsignedBigInteger('user_id')->nullable()->comment('Identificador del usuario');
            $table->string('firstname', 100)->comment('Nombres del solicitante');
            $table->string('fathername', 45)->comment('Apellido Paterno del solicitante');
            $table->string('mothername', 45)->comment('Apellido Materno del solicitante');
            $table->string('email')->comment('Correo del solicitante');
            $table->string('dni', 8)->comment('Correo del solicitante');
            $table->string('telefono', 15)->nullable()->comment('Teléfono actual');
            $table->string('telefono_emergencia', 15)->nullable()->comment('Teléfono de emergencia');
            $table->unsignedBigInteger('operador_id')->nullable()->comment('Identificador de operador');
            $table->unsignedTinyInteger('tipo_solicitud_id')->comment('Identificador del tipo de solicitud');
            $table->string('detalle', 500)->comment('Detalle de solicitud presentada');
            $table->string('respuesta', 300)->nullable()->comment('Respuesta del supervisor a la solicitud presentada');
            $table->boolean('estado')->default(true)->comment('Estado: atendido o presentado (true-false)');
            $table->timestamps();
            //$table->softDeletes();

            $table->foreign('tipo_solicitud_id')->references('id')->on('tipo_solicitudes');
            $table->foreign('operador_id')->references('id')->on('operadores');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('solicitudes');
    }
}
