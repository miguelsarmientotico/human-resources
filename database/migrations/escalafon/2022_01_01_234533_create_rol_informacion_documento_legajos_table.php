<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRolInformacionDocumentoLegajosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rol_informacion_documento_legajos', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de registro de rol de documentos legajos');
            $table->unsignedTinyInteger('persona_id')->comment('Identificador de persona');
            $table->unsignedTinyInteger('documento_legajo_id')->comment('Identificador de documento legajo');
            $table->unsignedTinyInteger('rol_id')->comment('Identificador de rol');
            $table->unsignedTinyInteger('informacion_rol_id')->comment('Identificador de información de rol');
            
            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('persona_id')->references('id')->on('personas')->onUpdate('cascade');
            $table->foreign('documento_legajo_id')->references('id')->on('documento_legajos')->onUpdate('cascade');
            $table->foreign('rol_id')->references('id')->on('roles')->onUpdate('cascade');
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
        Schema::dropIfExists('rol_informacion_documento_legajos');
    }
}
