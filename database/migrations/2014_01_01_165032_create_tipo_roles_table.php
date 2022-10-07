<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTipoRolesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tipo_roles', function (Blueprint $table) {
          $table->tinyIncrements('id')->comment('Tipo de Roles');
            $table->string('descripcion', 100)->comment("nombre del Tipo");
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
        Schema::dropIfExists('tipo_roles');
    }
}
