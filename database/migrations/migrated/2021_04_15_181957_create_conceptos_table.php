<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConceptosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('conceptos', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador del registro');
            $table->string('nombre',191)->comment('Nombre o descripción del concepto');
            $table->boolean('estado')->default(true)->comment('Estado: activo o inactivo (true-false)');
            $table->softDeletes();
        });

        \DB::statement("insert into conceptos(nombre, estado) values
            ('Inscripción', true), 
            ('Pensión 1', true), 
            ('Pensión 2', true), 
            ('Pensión 3', true),
            ('Suficiencia', true);");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('conceptos');
    }
}
