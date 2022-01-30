<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PersonaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //
        Schema::create('personas', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de legajo');
            $table->string('codigo')->comment('Codigo del personal');
            $table->string('primer_nombre')->comment('Primer nombre del personal');
            $table->string('segundo_nombre')->comment('Segundo nombre del personal');
            $table->string('primer_apellido')->comment('Apellido paterno del personal');
            $table->string('segundo_apellido')->comment('Apellido Materno del personal');
            $table->string('nacionalidad')->comment('Nacionalidad del personal');
            $table->string('sexo')->comment('Sexo del personal');
            $table->string('correo_insitucional')->comment('Correo institucional del personal');
            $table->string('correo_personal')->comment('Correo principal del personal');
            $table->string('telefono')->comment('Telefono del personal');
            $table->string('celular')->comment('Celular del personal');
            $table->string('estado_civil')->comment('Estado civil del personal');
            $table->string('edad')->comment('Edad del personal');
            //$table->boolean('estado')->default(true)->comment("estado de la tabla 1:activo - 2:desactivo");
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
        Schema::dropIfExists('personas');
    }
}
