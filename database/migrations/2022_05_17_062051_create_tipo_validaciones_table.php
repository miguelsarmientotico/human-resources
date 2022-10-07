<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTipoValidacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tipo_validaciones', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de registro de Tipo de Validacion');
            $table->string('nombre', 50)->comment("Descripción del tipo de Validacion");
            $table->string('url', 200)->comment("Descripción del tipo de Validacion");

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
        Schema::dropIfExists('tipo_validaciones');
    }
}
