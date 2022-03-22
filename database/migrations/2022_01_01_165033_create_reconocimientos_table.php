<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReconocimientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reconocimientos', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de registro de los reconocimientos del personal');            
            $table->unsignedTinyInteger('tipo_reconocimiento_id')->comment('Identificador de tipos de reconocimiento del personal');
            $table->integer('tiempo_efectivo')->comment('tiempo efectivo laboral');
            $table->date('fecha')->comment('Fecha de obtención del reconocimiento');
            $table->unsignedTinyInteger('informacion_rol_id')->nullable()->comment('Rol Informacion Id');
            //$table->unsignedTinyInteger('documento_legajo_id')->nullable()->comment('Rol Informacion Id');

            $table->timestamps();
            $table->softDeletes();            

            $table->foreign('tipo_reconocimiento_id')->references('id')->on('tipo_reconocimientos')->onUpdate('cascade');
            $table->foreign('informacion_rol_id')->nullable()->references('id')->on('informacion_roles')->onUpdate('cascade');
            //$table->foreign('documento_legajo_id')->nullable()->references('id')->on('documento_legajos')->onUpdate('cascade');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('reconocimientos');
    }
}
