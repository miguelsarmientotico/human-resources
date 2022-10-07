<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLeyUbicacionToInformacionRolTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('informacion_roles', function (Blueprint $table) {
            $table->unsignedTinyInteger('ubicacion_id')->comment('Ubicacion Id');
            $table->foreign('ubicacion_id')->references('id')->on('ubicaciones')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('informacion_roles', function (Blueprint $table) {
            //
        });
    }
}
