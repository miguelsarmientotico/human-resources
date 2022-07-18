<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVerificacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('verificaciones', function (Blueprint $table) {
            $table->id();
            $table->timestamp('fecha_hora')->comment('Fecha y hora que se registra');
            $table->enum('estado', ['Presente','Ausente'])->comment('tipo');
            $table->unsignedTinyInteger('informacion_rol_id')->comment('Identificador de la informacion rol');
            
            $table->timestamps();
            $table->softDeletes();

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
        Schema::dropIfExists('verificaciones');
    }
}
