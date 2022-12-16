<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUbicacionDependenciaHistorialesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ubicacion_dependencia_historiales', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('rol_informacion_documento_legajo_id')->comment('Identificador del rol_informacion_documento_legajo');
            $table->date('fecha_inicio')->comment('fecha de inicio');
            $table->date('fecha_fin')->nullable()->comment('fecha de fin ');
            $table->boolean('estado')->comment('estado unico de la ubicaion');
            $table->unsignedInteger('ubicacion_id')->comment('Identificador de la ubicacion');
            $table->unsignedInteger('dependencia_id')->comment('Identificador de la dependencia');
            $table->timestamps();
            $table->softDeletes();            
            $table->foreign('rol_informacion_documento_legajo_id')->references('id')->on('rol_informacion_documento_legajos')->onUpdate('cascade');
            $table->foreign('ubicacion_id')->references('id')->on('ubicaciones')->onUpdate('cascade');
            $table->foreign('dependencia_id')->references('id')->on('dependencias')->onUpdate('cascade');
       });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ubicacion_dependencia_historiales');
    }
}
