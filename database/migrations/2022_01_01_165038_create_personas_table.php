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
            $table->string('nombres', 50)->comment("Nombre de la persona");
            $table->string('apellido_paterno', 50)->comment("Apellido paterno de la persona");
            $table->string('apellido_materno', 50)->default('-')->comment("Apellido materno de la persona");
            $table->string('nacionalidad', 50)->nullable()->comment("Nacionalidad de la persona");
            $table->enum('sexo', ['Masculino', 'Femenino', 'ND'])->comment('Sexo de la persona');
            $table->enum('estado_civil', ['Soltero', 'Casado', 'Divorciado', 'Conviviente', 'Viudo', 'ND'])->comment('Estado Civil de la persona');
            $table->date('fecha_nacimiento')->nullable()->comment("Fecha de nacimiento");
            $table->string('correo_institucional', 50)->nullable()->comment("Correo institucional de la persona");
            $table->string('correo_principal', 50)->nullable()->comment("Correo principal de la persona");
            $table->string('grupo_sanguineo', 4)->nullable()->comment("Grupo sanguineo de la persona");
            $table->string('path', 255)->nullable()->comment('ruta de almacenamiento de archivos');
            
            $table->timestamps();
            $table->softDeletes()->comment('Fecha de eliminación de la persona');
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
