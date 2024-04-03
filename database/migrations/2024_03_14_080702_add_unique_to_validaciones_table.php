<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUniqueToValidacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('validaciones', function (Blueprint $table) {
            $table->unique(['persona_id', 'formulario_validacion_tipo_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('validaciones', function (Blueprint $table) {
            $table->dropUnique('validaciones_persona_id_formulario_validacion_tipo_id_unique');
        });
    }
}
