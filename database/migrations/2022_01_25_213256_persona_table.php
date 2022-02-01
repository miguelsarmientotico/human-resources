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
            $table->string('codigo', 7)->comment('Codigo del personal');
            $table->string('nombres', 35)->comment('Nombre del personal');
            // $table->string('segundo_nombre')->comment('Segundo nombre del personal');
            $table->string('primer_apellido', 20)->comment('Apellido paterno del personal');
            $table->string('segundo_apellido', 20)->comment('Apellido Materno del personal');
            $table->string('nacionalidad', 15)->comment('Nacionalidad del personal');
            $table->string('sexo', 20)->comment('Sexo del personal');
            $table->string('correo_insitucional', 50)->comment('Correo institucional del personal');
            $table->string('correo_personal', 50)->comment('Correo principal del personal');
            $table->string('telefono', 15)->comment('Telefono del personal');
            $table->string('celular', 20)->comment('Celular del personal');
            $table->string('estado_civil', 20)->comment('Estado civil del personal');
            $table->string('edad', 3)->comment('Edad del personal');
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
