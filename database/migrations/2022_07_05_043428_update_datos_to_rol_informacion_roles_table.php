<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateDatosToRolInformacionRolesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('informacion_roles', function (Blueprint $table) {
            $table->dropColumn('codigo');
            $table->dropColumn('estado');
            $table->string('path', 255)->nullable()->comment('Ruta de la ruta del archivo');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('rol_informacion_roles', function (Blueprint $table) {
            //
        });
    }
}
