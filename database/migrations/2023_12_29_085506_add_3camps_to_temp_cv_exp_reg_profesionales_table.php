<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Add3campsToTempCvExpRegProfesionalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('temp_cv_exp_reg_profesionales', function (Blueprint $table) {
            $table->string('colegio_profesional')->nullable();
            $table->string('codigo_colegio')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('temp_cv_exp_reg_profesionales', function (Blueprint $table) {
            //
        });
    }
}
