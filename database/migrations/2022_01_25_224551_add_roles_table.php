<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRolesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id('rolId')->comment('Identificador del rol');
            $table->string('rolNombre', 20)->comment('Nombre del rol');
            $table->string('rolDescription', 100)->comment('Descripcion del rol');
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['rolId']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('roles');
    }
}
