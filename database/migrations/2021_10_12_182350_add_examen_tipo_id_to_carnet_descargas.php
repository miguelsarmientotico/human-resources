<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddExamenTipoIdToCarnetDescargas extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('carnet_descargas', function (Blueprint $table) {
            $table->unsignedTinyInteger('examen_tipo_id')->default(2)->comment('Identificador del tipo de examen');
            
            $table->foreign('examen_tipo_id')->references('id')->on('examen_tipos');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('carnet_descargas', function (Blueprint $table) {
            //
        });
    }
}
