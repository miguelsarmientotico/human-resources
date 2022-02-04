<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePermisosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('permisos', function (Blueprint $table) {
            $table->id()->comment('');
            $table->string('name', 40)->comment('Nombre o descripción del ubigeo total');
            $table->string('description')->comment('enlace de la ruta de la aplicacion');
            $table->string('parentid')->comment('enlace de la ruta de la aplicacion');
            $table->string('endpoint')->comment('enlace de la ruta de la aplicacion');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('permisos');
    }
}
