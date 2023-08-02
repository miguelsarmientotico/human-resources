<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateSchemaToTempCvExpExternaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('temp_cv_exp_externas', function (Blueprint $table) {
            $table->dropColumn(['pais', 'estado']);
            $table->string('cargo')->nullable();
            $table->string('descripcion_cargo')->nullable();
            $table->string('dedicacion')->nullable();
            $table->date('fecha_inicio')->nullable();
            $table->date('fecha_fin')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('temp_cv_exp_externa', function (Blueprint $table) {
            //
        });
    }
}
