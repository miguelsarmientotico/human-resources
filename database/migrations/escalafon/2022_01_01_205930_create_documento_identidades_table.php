<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDocumentoIdentidadesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('documento_identidades', function (Blueprint $table) {
            $table->tinyIncrements('id');
            $table->unsignedBigInteger('tipo_documento_id');
            $table->foreign('tipo_documento_id')->references('id')->on('tipo_documentos')->comment("id tipo documento");
            $table->string('numero_documento')->comment("nombre del archivo");
            $table->string('servicio_militar')->nullable()->comment("nombre del archivo");
            $table->string('arma_militar')->nullable()->comment("nombre del archivo");
            $table->string('clase_militar')->nullable()->comment("nombre del archivo");
            $table->string('grado_militar')->nullable()->comment("nombre del archivo");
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
        Schema::dropIfExists('documento_identidades');
    }
}
