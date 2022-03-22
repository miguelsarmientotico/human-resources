<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRolUsuariosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rol_usuarios', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador del Rol Usuario');
            $table->string('nombre', 100)->comment("nombre de la dependencia");
            $table->string('descripcion', 100)->comment("nombre de la dependencia");
            $table->timestamps();
            $table->softDeletes();       
            
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('rol_usuarios');
    }
}
