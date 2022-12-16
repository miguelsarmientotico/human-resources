<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSolicitudDocumentosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('solicitud_documentos', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('usuario_id')->comment('usuario perteneciente');
            $table->date('fecha_solicitud')->comment('fecha de solicitud');
            $table->boolean('estado')->comment('estado de la solicitud');
            $table->string('codigo')->comment('codigo de pago bancario');
            $table->unsignedInteger('archivo_id')->nullable()->comment('id del documento emitido');
            $table->timestamps();
            $table->softDeletes();            
            $table->foreign('usuario_id')->references('id')->on('users')->onUpdate('cascade');
            $table->foreign('archivo_id')->references('id')->on('archivos')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('solicitud_documentos');
    }
}
