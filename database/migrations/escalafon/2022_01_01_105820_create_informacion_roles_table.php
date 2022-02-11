<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInformacionRolesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('informacion_roles', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de registro de información de rol');
            $table->string('codigo', 20)->comment("Codigo del trabajador");
            $table->enum('estado', ['A', 'I', 'R', 'C'])->comment("Estado del rol: Activo, Inactivo, Retirado, Cese");
            $table->char('horas_semanales', 2)->comment("Duracion se horas laborales a la semana");
            $table->unsignedTinyInteger('tipo_categoria_id')->comment('Identificador de categoría');
            $table->string('observacion', 250)->comment("Observacion realizada");
            $table->unsignedTinyInteger('cargo_laboral_id')->comment('Identificador de carga laboral');
            // $table->unsignedTinyInteger('estudio_id')->comment('Identificador de estudios');
            $table->unsignedTinyInteger('historial_id')->comment('Identificador de historial');
            $table->unsignedTinyInteger('info_licencia_id')->comment('Identificador de información de licencia');
            $table->unsignedTinyInteger('info_reconocimiento_id')->comment('Identificador de tipo de reconocimiento');

            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('tipo_categoria_id')->references('id')->on('tipo_categorias')->onUpdate('cascade');
            $table->foreign('cargo_laboral_id')->references('id')->on('cargo_laborales')->onUpdate('cascade');
            // $table->foreign('estudio_id')->references('id')->on('estudios')->onUpdate('cascade');
            $table->foreign('historial_id')->references('id')->on('historiales')->onUpdate('cascade');

            $table->foreign('info_licencia_id')->references('id')->on('info_licencias')->onUpdate('cascade');
            $table->foreign('info_reconocimiento_id')->references('id')->on('reconocimientos')->onUpdate('cascade');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('informacion_roles');
    }
}
