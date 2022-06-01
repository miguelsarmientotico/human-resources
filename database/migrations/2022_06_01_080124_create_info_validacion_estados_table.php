<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInfoValidacionEstadosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('info_validacion_estados', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador del estdo de info validacion');
            $table->string('nombre', 100)->comment("Nombre del estdo de info validacion");
            $table->string('descripcion', 250)->comment("Descripcion del estdo de info validacion");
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
        Schema::dropIfExists('info_validacion_estados');
    }
}
