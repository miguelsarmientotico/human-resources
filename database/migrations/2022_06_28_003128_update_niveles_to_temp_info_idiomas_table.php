<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateNivelesToTempInfoIdiomasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        \DB::statement("ALTER TABLE temp_info_idiomas ALTER COLUMN nivel_conversacion type character varying(20)");
        \DB::statement("ALTER TABLE temp_info_idiomas ALTER COLUMN nivel_escritura type character varying(20)");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('temp_info_idiomas', function (Blueprint $table) {
            //
        });
    }
}
