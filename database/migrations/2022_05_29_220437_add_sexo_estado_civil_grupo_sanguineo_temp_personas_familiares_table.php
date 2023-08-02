<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSexoEstadoCivilGrupoSanguineoTempPersonasFamiliaresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //
        Schema::table('temp_persona_familiares', function (Blueprint $table) {
            $table->string('sexo', 50)->nullable()->comment('Sexo de la persona');
            $table->string('estado_civil', 50)->nullable()->comment('Estado Civil de la persona');
            $table->string('grupo_sanguineo', 50)->nullable()->comment('Sexo de la persona');
        });
        
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
        Schema::table('temp_persona_familiares', function (Blueprint $table) {
            $table->dropColumn('sexo');
            $table->dropColumn('estado_civil');
            $table->dropColumn('grupo_sanguineo');
        });

    }
}
