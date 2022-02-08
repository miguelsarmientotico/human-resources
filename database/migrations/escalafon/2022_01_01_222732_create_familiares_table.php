<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFamiliaresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('familiares', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de registro de familia');
            $table->unsignedTinyInteger('titular_persona_id')->comment('Identificador de titular persona');
            $table->unsignedTinyInteger('familiar_persona_id')->comment('Identificador del familiar de la persona');
            $table->unsignedTinyInteger('tipo_familiar_id')->comment('Identificador de tipo de vínculo familiar');
            
            $table->timestamps();
            $table->softDeletes();    
            
            $table->foreign('titular_persona_id')->references('id')->on('personas')->onUpdate('cascade');
            $table->foreign('familiar_persona_id')->references('id')->on('personas')->onUpdate('cascade');
            $table->foreign('tipo_familiar_id')->references('id')->on('tipo_familiares')->onUpdate('cascade');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('familiares');
    }
}
