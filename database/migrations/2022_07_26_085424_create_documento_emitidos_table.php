<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDocumentoEmitidosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('documento_emitidos', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de la asistencia');
            $table->unsignedTinyInteger('user_id')->comment('Identificador del usuario');
            $table->unsignedTinyInteger('trabajador_id')->comment('tabajador del cual se emite documento');
            $table->date('fecha')->comment('fecha ');
            $table->unsignedTinyInteger('documento_legajo_id')->comment('Documento Legajo Id');
            $table->string('correlativo')->comment('Correlativo');
            $table->string('sufijo')->comment('Sufijo');

            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('user_id')->references('id')->on('users')->onUpdate('cascade');
            $table->foreign('trabajador_id')->references('id')->on('rol_informacion_documento_legajos')->onUpdate('cascade');
            $table->foreign('documento_legajo_id')->references('id')->on('documento_legajos')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('documento_emitidos');
    }
}
