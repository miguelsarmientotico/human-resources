<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdmisionEscuelasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('admision_escuelas', function (Blueprint $table) {
            $table->smallIncrements('id')->comment('Identificador del registro');   
            $table->char('nues', 3)->comment('Código de escuela');
            $table->char('admision_area', 1)->comment('Area para DUA');
            $table->boolean('estado_suficiencia')->default(false)->comment('Activa suficiencia de la escuela');
            $table->boolean('estado_especialidad')->default(false)->comment('Activa especialidad de la escuela');
            $table->boolean('estado')->default(true)->comment('Escuela activa');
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
        Schema::dropIfExists('admision_escuelas');
    }
}
