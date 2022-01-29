<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUsersRolesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users_roles', function (Blueprint $table) {
            $table->id('idUsersRoles')->comment('Identificador del rol usuario');
            $table->foreignId('idUser')->comment('Identifilcador del Usuario');
            $table->foreignId('idRol')->comment('Identificador del Rol');
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['idUsersRoles']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users_roles');
    }
}
