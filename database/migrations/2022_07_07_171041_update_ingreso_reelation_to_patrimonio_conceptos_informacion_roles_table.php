<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateIngresoReelationToPatrimonioConceptosInformacionRolesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('patrimonio_conceptos_informacion_roles', function (Blueprint $table) {
            $table->dropColumn('informacion_rol_id');
            $table->unsignedTinyInteger('rol_informacion_documento_legajo_id')->comment('Identificador del RolInformacionDocumentoLegajo');
            $table->foreign('rol_informacion_documento_legajo_id')->references('id')->on('rol_informacion_documento_legajos')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('patrimonio_conceptos_informacion_roles', function (Blueprint $table) {
            //
        });
    }
}
