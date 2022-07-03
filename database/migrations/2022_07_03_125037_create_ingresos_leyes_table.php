<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIngresosLeyesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ingresos_leyes', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('id de ingresos leyes');
            $table->unsignedTinyInteger('ingreso_id')->comment('Identificador del ubigeo de nacimiento');
            $table->unsignedTinyInteger('informacion_rol_id')->comment('Identificador del persona familiar');

            $table->timestamps();
            $table->softDeletes();            
            
            $table->foreign('ingreso_id')->references('id')->on('ingresos')->onUpdate('cascade');
            $table->foreign('informacion_rol_id')->references('id')->on('informacion_roles')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ingresos_leyes');
    }
}
