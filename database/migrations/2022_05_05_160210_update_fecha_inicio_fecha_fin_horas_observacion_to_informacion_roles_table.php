<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateFechaInicioFechaFinHorasObservacionToInformacionRolesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      \DB::statement("ALTER TABLE informacion_roles ALTER COLUMN horas_semanales DROP NOT NULL");
      \DB::statement("ALTER TABLE informacion_roles ALTER COLUMN fecha_inicio DROP NOT NULL");
      \DB::statement("ALTER TABLE informacion_roles ALTER COLUMN fecha_fin DROP NOT NULL");
      \DB::statement("ALTER TABLE informacion_roles ALTER COLUMN observacion DROP NOT NULL");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('informacion_roles', function (Blueprint $table) {
            //
        });
    }
}
