<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBiometricoTempTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('biometrico_temp', function (Blueprint $table) {
            $table->id();
            $table->integer('numero_documento')->comment('Identificador del usuario');
            $table->timestamp('fecha_hora')->comment('Fecha y hora que se registra');
            $table->integer('tipo')->comment('tipo');
            $table->unsignedTinyInteger('user_id')->comment('Identificador del usuario');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('biometrico_temp');
    }
}
