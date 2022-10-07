<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateNivelToInfoIdiomasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('info_idiomas', function (Blueprint $table) {
            $table->string('nivel_conversacion', 20)->change();
            $table->string('nivel_escritura', 20)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('info_idiomas', function (Blueprint $table) {
            //
        });
    }
}
