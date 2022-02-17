<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTipoReconocimientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tipo_reconocimientos', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de registro de informacion de tipos de reconocimiento del personal');
            $table->string('descripcion', 50)->comment("Descripción del tipo Reconocimiento");
            $table->date('fecha')->comment('Fecha de obtención del reconocimiento');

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
        Schema::dropIfExists('tipo_reconocimientos');
    }
}
