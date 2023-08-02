<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLatitudLongitudToPapeletaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('papeleta', function (Blueprint $table) {
            $table->decimal('latitud', 9, 7)->nullable()->comment('Latitud de la ubicación de la papeleta');
            $table->decimal('longitud', 9, 7)->nullable()->comment('Longitud de la ubicación de la papeleta');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('papeleta', function (Blueprint $table) {
            $table->dropColumn('latitud');
            $table->dropColumn('longitud');
        });
    }
}
