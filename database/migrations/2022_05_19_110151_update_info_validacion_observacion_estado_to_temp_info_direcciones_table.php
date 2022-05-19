<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateInfoValidacionObservacionEstadoToTempInfoDireccionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      \DB::statement("ALTER TABLE temp_info_direcciones ALTER COLUMN info_validacion_id DROP NOT NULL");
      \DB::statement("ALTER TABLE temp_info_direcciones ALTER COLUMN observaciones DROP NOT NULL");
      \DB::statement("ALTER TABLE temp_info_direcciones ALTER COLUMN estado DROP NOT NULL");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('temp_info_direcciones', function (Blueprint $table) {
            //
        });
    }
}
