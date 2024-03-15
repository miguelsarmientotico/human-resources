<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeInfoValidacionToCvTablesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('temp_cv_estudios', function (Blueprint $table) {
            $table->dropColumn('temp_info_cv_id');
            $table->unsignedInteger('info_validacion_id')->nullable()->comment('id de la info validacion');
            $table->foreign('info_validacion_id')->references('id')->on('info_validaciones')->onUpdate('cascade');
        });
        Schema::table('temp_cv_exp_actividad_servicios', function (Blueprint $table) {
            $table->dropColumn('temp_info_cv_id');
            $table->unsignedInteger('info_validacion_id')->nullable()->comment('id de la info validacion');
            $table->foreign('info_validacion_id')->references('id')->on('info_validaciones')->onUpdate('cascade');
        });
        Schema::table('temp_cv_exp_cargos', function (Blueprint $table) {
            $table->dropColumn('temp_info_cv_id');
            $table->unsignedInteger('info_validacion_id')->nullable()->comment('id de la info validacion');
            $table->foreign('info_validacion_id')->references('id')->on('info_validaciones')->onUpdate('cascade');
        });
        Schema::table('temp_cv_exp_docencias', function (Blueprint $table) {
            $table->dropColumn('temp_info_cv_id');
            $table->unsignedInteger('info_validacion_id')->nullable()->comment('id de la info validacion');
            $table->foreign('info_validacion_id')->references('id')->on('info_validaciones')->onUpdate('cascade');
        });
        Schema::table('temp_cv_exp_evento_profesionales', function (Blueprint $table) {
            $table->dropColumn('temp_info_cv_id');
            $table->unsignedInteger('info_validacion_id')->nullable()->comment('id de la info validacion');
            $table->foreign('info_validacion_id')->references('id')->on('info_validaciones')->onUpdate('cascade');
        });
        Schema::table('temp_cv_exp_evento_sociales', function (Blueprint $table) {
            $table->dropColumn('temp_info_cv_id');
            $table->unsignedInteger('info_validacion_id')->nullable()->comment('id de la info validacion');
            $table->foreign('info_validacion_id')->references('id')->on('info_validaciones')->onUpdate('cascade');
        });
        Schema::table('temp_cv_exp_externas', function (Blueprint $table) {
            $table->dropColumn('temp_info_cv_id');
            $table->unsignedInteger('info_validacion_id')->nullable()->comment('id de la info validacion');
            $table->foreign('info_validacion_id')->references('id')->on('info_validaciones')->onUpdate('cascade');
        });
        Schema::table('temp_cv_exp_membresias', function (Blueprint $table) {
            $table->dropColumn('temp_info_cv_id');
            $table->unsignedInteger('info_validacion_id')->nullable()->comment('id de la info validacion');
            $table->foreign('info_validacion_id')->references('id')->on('info_validaciones')->onUpdate('cascade');
        });
        Schema::table('temp_cv_exp_publicaciones', function (Blueprint $table) {
            $table->dropColumn('temp_info_cv_id');
            $table->unsignedInteger('info_validacion_id')->nullable()->comment('id de la info validacion');
            $table->foreign('info_validacion_id')->references('id')->on('info_validaciones')->onUpdate('cascade');
        });
        Schema::table('temp_cv_exp_reconocimientos', function (Blueprint $table) {
            $table->dropColumn('temp_info_cv_id');
            $table->unsignedInteger('info_validacion_id')->nullable()->comment('id de la info validacion');
            $table->foreign('info_validacion_id')->references('id')->on('info_validaciones')->onUpdate('cascade');
        });
        Schema::table('temp_cv_exp_reg_profesionales', function (Blueprint $table) {
            $table->dropColumn('temp_info_cv_id');
            $table->unsignedInteger('info_validacion_id')->nullable()->comment('id de la info validacion');
            $table->foreign('info_validacion_id')->references('id')->on('info_validaciones')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cv_tables', function (Blueprint $table) {
            //
        });
    }
}
