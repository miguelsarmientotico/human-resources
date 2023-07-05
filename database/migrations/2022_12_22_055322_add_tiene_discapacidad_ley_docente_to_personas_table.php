<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTieneDiscapacidadLeyDocenteToPersonasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('personas', function (Blueprint $table) {
            $table->enum('tiene_discapacidad',['SI','NO'])->default('NO')->comment('usuario perteneciente');
            $table->enum('era_docente_ley_3220',['SI','NO'])->default('NO')->comment('usuario perteneciente');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('personas', function (Blueprint $table) {
            //
        });
    }
}
