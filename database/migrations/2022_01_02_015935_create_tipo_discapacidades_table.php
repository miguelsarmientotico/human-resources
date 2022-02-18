<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTipoDiscapacidadesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tipo_discapacidades', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de registro de tipo de discapacidad del personal');
            $table->string('descripcion', 50)->comment("Descripción del tipo discapacidad");
            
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
        Schema::dropIfExists('tipo_discapacidades');
    }
}
