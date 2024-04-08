<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeInfoCvToTabsCvsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cv_exp_cargos', function (Blueprint $table) {
            $table->dropColumn('info_cv_id');
            $table->unsignedBigInteger('persona_id')->comment('Identificador de persona');
            $table->foreign('persona_id')->references('id')->on('personas')->onUpdate('cascade');
        });
        Schema::table('cv_exp_docencias', function (Blueprint $table) {
            $table->dropColumn('info_cv_id');
            $table->unsignedBigInteger('persona_id')->comment('Identificador de persona');
            $table->foreign('persona_id')->references('id')->on('personas')->onUpdate('cascade');
        });
        Schema::table('cv_exp_evento_profesionales', function (Blueprint $table) {
            $table->dropColumn('info_cv_id');
            $table->unsignedBigInteger('persona_id')->comment('Identificador de persona');
            $table->foreign('persona_id')->references('id')->on('personas')->onUpdate('cascade');
        });
        Schema::table('cv_exp_evento_sociales', function (Blueprint $table) {
            $table->dropColumn('info_cv_id');
            $table->unsignedBigInteger('persona_id')->comment('Identificador de persona');
            $table->foreign('persona_id')->references('id')->on('personas')->onUpdate('cascade');
        });
        Schema::table('cv_exp_externas', function (Blueprint $table) {
            $table->dropColumn('info_cv_id');
            $table->unsignedBigInteger('persona_id')->comment('Identificador de persona');
            $table->foreign('persona_id')->references('id')->on('personas')->onUpdate('cascade');
            $table->dropColumn('pais');
            $table->dropColumn('estado');
            $table->string('cargo')->nullable();
            $table->string('descripcion_cargo')->nullable();
            $table->string('dedicacion')->nullable();
            $table->date('fecha_inicio')->nullable();
            $table->date('fecha_fin')->nullable();
        });
        Schema::table('cv_exp_publicaciones', function (Blueprint $table) {
            $table->dropColumn('info_cv_id');
            $table->unsignedBigInteger('persona_id')->comment('Identificador de persona');
            $table->foreign('persona_id')->references('id')->on('personas')->onUpdate('cascade');
        });
        Schema::table('cv_exp_reconocimientos', function (Blueprint $table) {
            $table->dropColumn('info_cv_id');
            $table->unsignedBigInteger('persona_id')->comment('Identificador de persona');
            $table->foreign('persona_id')->references('id')->on('personas')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('_tabs_cvs', function (Blueprint $table) {
            //
        });
    }
}
