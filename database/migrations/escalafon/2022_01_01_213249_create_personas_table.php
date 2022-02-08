<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePersonasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('personas', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de registro de persona');
            $table->unsignedTinyInteger('documento_identidad_id')->comment('Identificador del tipo de documento');
            $table->string('nombres', 50)->comment("Nombre de la persona");
            $table->string('apellido_paterno', 50)->comment("Apellido paterno de la persona");
            $table->string('apellido_materno', 50)->comment("Apellido materno de la persona");
            $table->unsignedTinyInteger('info_direccion_id')->comment('Identificador del información adicional');
            $table->string('nacionalidad', 50)->comment("Nacionalidad de la persona");
            $table->enum('sexo', ['M', 'F'])->comment('Sexo de la persona');
            $table->date('fecha_nacimiento')->comment("Fecha de nacimiento");
            $table->string('edad', 50)->comment("Edad de la persona");
            $table->string('correo_institucional', 50)->nullable()->comment("Correo institucional de la persona");
            $table->string('correo_principal', 50)->comment("Correo principal de la persona");
            $table->string('telefono', 50)->comment("Telefono de la persona");
            $table->string('celular', 50)->comment("Celular de la persona");
            $table->enum('estado_civil', ['S', 'C', 'V', 'D'])->nullable()->comment("Estado civil de la persona: Soltero, Casado, Viudo, Divorciado");
            $table->char('grupo_sanguineo', 4)->nullable()->comment("Grupo sanguineo de la persona");
            
            $table->timestamps();
            $table->softDeletes()->comment('Fecha de eliminación del legajo');

            $table->foreign('documento_identidad_id')->references('id')->on('documento_identidades')->onUpdate('cascade');
            $table->foreign('info_direccion_id')->references('id')->on('info_direcciones')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('personas');
    }
}
