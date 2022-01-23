<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTipoSolicitudesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tipo_solicitudes', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de tipo de solicitud');
            $table->string('nombre', 50)->comment('Nombre del tipo de solicitud');
            $table->string('descripcion', 300)->nullable()->comment('Descripción del tipo de solicitud');
            $table->boolean('estado')->default(true)->comment('Estado: activo o inactivo (true-false)');
            $table->timestamps();
            $table->softDeletes()->comment('Fecha de eliminación del registro');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tipo_solicitudes');
    }
}
