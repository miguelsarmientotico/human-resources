<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInstitucionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('instituciones', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de registro de instituciones');
            $table->string('descripcion', 100)->comment("Descripcion del tipo Institucion");
            $table>unsignedTinyInteger('tipo_instituciones_id')->comment('Identificador de tipo de institucion');;
            $table>unsignedTinyInteger('ubigeo_id')->comment('Identificador de ubigeo');;

            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('tipo_institucion_id')->references('id')->on('tipo_instituciones')->onUpdate('cascade');
            $table->foreign('ubigeo_id')->references('id')->on('tipo_instituciones')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('instituciones');
    }
}
