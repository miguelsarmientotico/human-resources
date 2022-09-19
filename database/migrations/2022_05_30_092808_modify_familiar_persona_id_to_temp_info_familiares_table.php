<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyFamiliarPersonaIdToTempInfoFamiliaresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('temp_info_familiares', function (Blueprint $table) {
          $table->dropForeign('temp_info_familiares_familiar_persona_id_foreign');
          $table->foreign('familiar_persona_id')->references('id')->on('temp_personas')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('temp_info_familiares', function (Blueprint $table) {
            //
        });
    }
}
