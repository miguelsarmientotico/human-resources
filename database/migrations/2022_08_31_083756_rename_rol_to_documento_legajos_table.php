<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RenameRolToDocumentoLegajosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('documento_legajos', function (Blueprint $table) {
            $table->renameColumn('rol_informacion_documento_legajo', 'rol_informacion_documento_legajo_id', '');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('documento_legajos', function (Blueprint $table) {
            //
        });
    }
}
