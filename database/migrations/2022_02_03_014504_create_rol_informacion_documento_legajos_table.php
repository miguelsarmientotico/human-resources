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
            $table->id();
            $table->foreign('persona_id')->references('id')->on('personas')->comment("Descipcion del tipo Institucion");
            $table->foreign('documento_legajo_id')->references('id')->on('documento_legajos')->comment("Descipcion del tipo Institucion");
            $table->foreign('rol_id')->references('id')->on('roles')->comment("Descipcion del tipo Institucion");
            $table->foreign('informacion_rol_id')->references('id')->on('informacion_roles')->comment("Descipcion del tipo Institucion");
            $table->timestamps();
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
