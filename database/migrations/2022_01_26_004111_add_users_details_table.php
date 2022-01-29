<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUsersDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users_details', function (Blueprint $table) {
            $table->id('idUserDetails')->comment('Identificador del Detalles de Usuario');
            $table->string('firstname', 100)->comment('Nombres');
            $table->string('fathername', 45)->comment('Apellido Paterno');
            $table->string('mothername', 45)->comment('Apellido Materno');
            $table->string('phone', 20)->comment('Numero de Celular');
            $table->unsignedTinyInteger('docu_tipo_id')->comment('Identificador del tipo de documento de identidad');
            $table->string('ndoc', 15)->comment('Número del documento de identidad');
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['idUserDetails','docu_tipo_id', 'ndoc']);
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
    }
}
