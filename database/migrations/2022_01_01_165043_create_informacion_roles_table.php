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
            $table->date('fecha_inicio')->comment('Fecha inicio del puesto laboral');
            $table->date('fecha_fin')->comment('Fecha fin del puesto laboral');
            $table->unsignedTinyInteger('cargo_laboral_id')->comment('Identificador de carga laboral');
            $table->unsignedTinyInteger('tipo_categoria_id')->comment('Identificador de categoría');
            $table->unsignedTinyInteger('ubicacion_id')->comment('Ubicacion Id');
            $table->string('observacion', 250)->comment("Observacion realizada");

            $table->unsignedTinyInteger('rol_informacion_documento_legajo_id')->nullable()->comment('Rol Informacion Documento Legajo Id');

            //$table->unsignedTinyInteger('historial_id')->comment('Identificador de historial');
            //$table->unsignedTinyInteger('info_reconocimiento_id')->comment('Identificador de tipo de reconocimiento');

            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('ubicacion_id')->references('id')->on('ubicaciones')->onUpdate('cascade');
            $table->foreign('tipo_categoria_id')->references('id')->on('tipo_categorias')->onUpdate('cascade');
            $table->foreign('cargo_laboral_id')->references('id')->on('cargo_laborales')->onUpdate('cascade');
            $table->foreign('rol_informacion_documento_legajo_id')->nullable()->references('id')->on('rol_informacion_documento_legajos')->onUpdate('cascade');

            //$table->foreign('historial_id')->nullable()->references('id')->on('historiales')->onUpdate('cascade');
            //$table->foreign('info_reconocimiento_id')->nullable()->references('id')->on('reconocimientos')->onUpdate('cascade');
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
