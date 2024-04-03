<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUserToEstadoValidacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('estado_validaciones', function (Blueprint $table) {
            $table->unsignedInteger('user_atencion_id')->nullable()->comment('user que atiende la validacion');
            $table->foreign('user_atencion_id')->references('id')->on('users')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('estado_validaciones', function (Blueprint $table) {
            //
        });
    }
}
