<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEstadoObservacionToInfoValidacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('info_validaciones', function (Blueprint $table) {
          $table->unsignedTinyInteger('estado_id')->nullable()->comment('Estado de Info validacion');
          $table->string('observacion', 250)->nullable()->comment("Referencia domicilio actual");
          $table->foreign('estado_id')->references('id')->on('info_validacion_estados')->onUpdate('cascade');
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
