<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTipoToBiometricoTemp extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('biometrico_temp', function (Blueprint $table) {
            $table->enum('tipo_trabajador', ['Administrativo','Docente'])->after('user_id')->comment('tipo de trabajador');
            $table->string('nombre_biometrico', 32)->after('tipo_trabajador')->comment('Nombre del biometrico');
            $table->string('motivo_cambio', 255)->nullable()->after('nombre_biometrico')->comment('Descripcion del motivo');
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
            $table->dropColumn('tipo_trabajador');
            $table->dropColumn('nombre_biometrico');
            $table->dropColumn('motivo_cambio');
        });
    }
}
