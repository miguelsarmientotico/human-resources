<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDataInfoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('data_info', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de registro de la  data');
            $table->string('nombres', 50)->comment("Nombre de la persona");
            $table->string('apellido_paterno', 50)->comment("Apellido paterno de la persona");
            $table->string('apellido_materno', 50)->comment("Apellido materno de la persona");
            $table->string('documento_identidad', 20)->comment("numero de documento de la persona");
            $table->string('correo_institucional', 40)->comment("correo");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('data_info');
    }
}
