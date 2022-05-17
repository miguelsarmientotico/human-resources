<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEstadoValidacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('estado_validaciones', function (Blueprint $table) {

            $table->tinyIncrements('id')->comment('Identificador del estado de la validacion');
            $table->string('nombre', 20)->comment("Nombre del Estado de Validacion");
            $table->string('descripcion', 50)->comment("Descripción del Estado de Validacion");
            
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
        Schema::dropIfExists('estado_validaciones');
    }
}
