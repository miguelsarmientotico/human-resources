<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddControlleraddInTipoValidacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tipo_validaciones', function (Blueprint $table) {
          $table->string('controlador', 50)->nullable()->comment("Controlador Tipo Validacion");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tipo_validaciones', function (Blueprint $table) {
            //
        });
    }
}
