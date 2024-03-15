<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFormularioTipoEstadoToValidacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('validaciones', function (Blueprint $table) {
            $table->enum('tipo_estado', ['NUEVO', 'PRIMERA ATENCION', 'OBSERVADO', 'CORREGIDO', 'FINALIZADO', 'MODIFICADO'])->default('NUEVO');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('validaciones', function (Blueprint $table) {
            //
        });
    }
}
