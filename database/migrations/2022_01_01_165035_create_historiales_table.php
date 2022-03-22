<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHistorialesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('historiales', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de registro de historial');
            $table->unsignedTinyInteger('tipo_periodo_id')->comment('Identificador de tipo periodo id');
            $table->date('fecha_inicio')->comment('Fecha inicio del historial');
            $table->date('fecha_fin')->comment('Fecha fin del historial');
            $table->unsignedTinyInteger('informacion_rol_id')->nullable()->comment('Rol Informacion Id');
            //$table->unsignedTinyInteger('documento_legajo_id')->nullable()->comment('Rol Informacion Id');

            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('tipo_periodo_id')->references('id')->on('tipo_periodos')->onUpdate('cascade');
            $table->foreign('informacion_rol_id')->nullable()->references('id')->on('informacion_roles')->onUpdate('cascade');
            //$table->foreign('documento_legajo_id')->nullable()->references('id')->on('documento_legajos')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('historiales');
    }
}
