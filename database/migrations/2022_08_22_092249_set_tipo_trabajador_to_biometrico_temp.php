<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class SetTipoTrabajadorToBiometricoTemp extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('biometrico_temp', function (Blueprint $table) {
            $table->dropColumn('tipo_trabajador');
            $table->dropColumn('nombre_biometrico');
            
            $table->unsignedTinyInteger('tipo_trabajador_id')->after('user_id')->comment('Identificador de tipo de trabajador');;
            $table->unsignedTinyInteger('biometrico_id')->after('tipo_trabajador_id')->comment('Identificador de biometrico');;

            $table->foreign('tipo_trabajador_id')->references('id')->on('tipo_trabajadores')->onUpdate('cascade');
            $table->foreign('biometrico_id')->references('id')->on('biometrico')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('biometrico_temp', function (Blueprint $table) {
            $table->dropColumn('tipo_trabajador_id');
            $table->dropColumn('biometrico_id');

            $table->enum('tipo_trabajador', ['Administrativo','Docente'])->after('user_id')->comment('tipo de trabajador');
            $table->string('nombre_biometrico', 32)->after('tipo_trabajador')->comment('Nombre del biometrico');
        });
    }
}
