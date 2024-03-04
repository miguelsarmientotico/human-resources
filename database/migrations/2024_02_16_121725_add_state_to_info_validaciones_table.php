<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStateToInfoValidacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('info_validaciones', function (Blueprint $table) {
            $table->boolean('sin_datos')->default(false)->comment("la validacion no contiene datos, ya que el trabajador lo declaro de esa manera");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('info_validaciones', function (Blueprint $table) {
            //
        });
    }
}
