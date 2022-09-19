<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePatrimonioConceptosInformacionRolesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('patrimonio_conceptos_informacion_roles', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de PatrimonioConceptosInformacionRoles');
            $table->unsignedTinyInteger('patrimonio_concepto_id')->comment('Identificador de PatrimonioConceptos');
            $table->unsignedTinyInteger('informacion_rol_id')->comment('Identificador del InformacionRol');

            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('patrimonio_concepto_id')->references('id')->on('patrimonio_conceptos')->onUpdate('cascade');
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
        Schema::dropIfExists('patrimonio_conceptos_informacion_roles');
    }
}
