<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAcronimoShortToDependenciasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('dependencias', function (Blueprint $table) {
          $table->string('acronimo',100)->nullable()->comment('Acronimo de la Dependencia');
          $table->string('short',100)->nullable()->comment('Short de la Dependencia');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('dependencias', function (Blueprint $table) {
          $table->dropColumn('acronimo');
          $table->dropColumn('short');
        });
    }
}
