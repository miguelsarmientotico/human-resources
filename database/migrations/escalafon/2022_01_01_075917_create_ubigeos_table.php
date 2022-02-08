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
            $table->tinyIncrements('id')->comment('Identificador de ubigeo');
            $table->string('codigo', 10)->comment('codigo de ubigeo');
            $table->string('departamento', 10)->comment('codigo de departamento');
            $table->string('provincia', 10)->comment('codigo de provincia');
            $table->string('distrito', 10)->comment('codigo de distrito');
            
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
