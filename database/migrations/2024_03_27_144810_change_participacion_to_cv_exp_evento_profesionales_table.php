<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeParticipacionToCvExpEventoProfesionalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cv_exp_evento_profesionales', function (Blueprint $table) {
            $table->dropColumn('participacion');
        });
        Schema::table('cv_exp_evento_profesionales', function (Blueprint $table) {
            $table->enum('participacion', ['ponente', 'asistente', 'organizador'])->nullable()->comment('Financiamiento');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cv_exp_evento_profesionales', function (Blueprint $table) {
            //
        });
    }
}
