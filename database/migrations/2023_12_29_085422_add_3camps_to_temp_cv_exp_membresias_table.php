<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Add3campsToTempCvExpMembresiasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('temp_cv_exp_membresias', function (Blueprint $table) {
            $table->string('codigo_afiliacion')->nullable();
            $table->string('anio_suscripcion')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('temp_cv_exp_membresias', function (Blueprint $table) {
            //
        });
    }
}
