<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLicenciadaToUniversidades extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('universidades', function (Blueprint $table) {
            $table->boolean('licenciada')->default(true)->comment('Para confirmar si tiene licenciamiento de sunedu o no');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('universidades', function (Blueprint $table) {
            $table->dropColumn('licenciada');
        });
    }
}
