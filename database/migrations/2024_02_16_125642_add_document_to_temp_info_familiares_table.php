<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDocumentToTempInfoFamiliaresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('temp_info_familiares', function (Blueprint $table) {
            $table->unsignedTinyInteger('documento_legajo_id')->nullable()->comment('Identificador de discapacidades');
            $table->foreign('documento_legajo_id')->references('id')->on('documento_legajos')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('temp_info_familiares', function (Blueprint $table) {
            //
        });
    }
}
