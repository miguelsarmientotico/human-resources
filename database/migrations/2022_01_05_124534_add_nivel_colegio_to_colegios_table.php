<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNivelColegioToColegiosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('colegios', function (Blueprint $table) {
            $table->char('nivel_colegio')->nullable()->comment('1: Bachillerato internacional, 
            2: COAR');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('colegios', function (Blueprint $table) {
            $table->dropColumn('nivel_colegio');
        });
    }
}
