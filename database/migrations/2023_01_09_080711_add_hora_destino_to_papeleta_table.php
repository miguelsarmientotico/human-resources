<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddHoraDestinoToPapeletaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('papeleta', function (Blueprint $table) {
            $table->time('hora_destino')->after('hora_retorno_propuesto')->nullable()->comment('Hora de llegada a destino');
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
            $table->dropColumn('hora_destino');
        });
    }
}
