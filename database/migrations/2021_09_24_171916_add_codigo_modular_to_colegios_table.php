<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCodigoModularToColegiosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('colegios', function (Blueprint $table) {
            $table->char('codigo_modular', 7)->nullable()->unique()->comment('Código modular ESCALE del colegio');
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
            $table->dropColumn('codigo_modular');
        });
    }
}
