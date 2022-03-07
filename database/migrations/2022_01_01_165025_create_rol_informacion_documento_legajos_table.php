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
            $table->unsignedTinyInteger('rol_usuario_id')->comment('Identificador del rol del usuario');
            $table->unsignedTinyInteger('informacion_rol_id')->nullable()->comment('Identificador de información de rol');

            $table->string('path', 255)->nullable()->comment('Ruta de la ruta del archivo');

            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('persona_id')->references('id')->on('personas')->onUpdate('cascade');
            $table->foreign('rol_usuario_id')->references('id')->on('rol_usuarios')->onUpdate('cascade');
            $table->foreign('informacion_rol_id')->nullable()->references('id')->on('informacion_roles')->onUpdate('cascade');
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
