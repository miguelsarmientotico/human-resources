<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateSexoEstadoCivilGrupoSanguineoTempPersonasFamiliaresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        \DB::statement("ALTER TABLE temp_persona_familiares DROP COLUMN sexo;");
        \DB::statement("ALTER TABLE temp_persona_familiares DROP COLUMN estado_civil;");
        \DB::statement("ALTER TABLE temp_persona_familiares DROP COLUMN grupo_sanguineo;");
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
        });
    }
}
