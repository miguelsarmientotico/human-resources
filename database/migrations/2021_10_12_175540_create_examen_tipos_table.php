<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExamenTiposTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('examen_tipos', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador del registro');
            $table->string('nombre', 30);
            $table->string('nombre_corto', 10);
            $table->boolean('estado')->comment('activo, inactivo');
        });

        /** INSERTAR LOS TIPOS DE EXAMENES */
        \DB::statement("insert into examen_tipos(nombre, nombre_corto, estado) values ('Conocimientos', 'Conoc.', true), ('Proficiencia', 'Profic.', false),('Primer Examen', '1er. Ex.', false),('Segundo Examen', '2do. Ex.', false),('Ponderado', 'Ponderado', false);");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('examen_tipos');
    }
}
