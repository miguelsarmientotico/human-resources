<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUbigeosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ubigeos', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de registro de ubigeo');
            $table->char('codigo', 6)->comment('Código completo de ubigeo');
            $table->char('pais', 3)->comment('Código ubigeo del pais');
            $table->char('departamento', 2)->comment('codigo de departamento');
            $table->char('provincia', 2)->comment('codigo de provincia');
            $table->char('distrito', 2)->comment('codigo de distrito');
            $table->string('descripcion', 100)->comment("Descripción del ubigeo");
            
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
        Schema::dropIfExists('ubigeos');
    }
}
