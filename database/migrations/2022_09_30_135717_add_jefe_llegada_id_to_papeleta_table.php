<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddJefeLlegadaIdToPapeletaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('papeleta', function (Blueprint $table) {
            $table->unsignedTinyInteger('jefe_llegada_id')->after('jefe_retorno_id')->nullable()->comment('Identificador de jefe que verifica la llegada a la dependencia origen');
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
            $table->dropColumn('jefe_llegada_id');
        });
    }
}
