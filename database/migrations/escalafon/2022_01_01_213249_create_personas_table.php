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
            $table->tinyIncrements('id')->comment('Identificador de legajo');
            $table->unsignedTinyInteger('documento_identidad_id')->comment('Identificador del tipo de solicitud');
            $table->string('nombres', 50)->comment("Descripcion del tipo discapacidad");
            $table->string('apellido_paterno', 50)->comment("Descripcion del tipo discapacidad");
            $table->string('apellido_materno', 50)->comment("Descripcion del tipo discapacidad");
            $table->unsignedTinyInteger('info_adicional_id')->comment('Identificador del información adicional');
            $table->string('nacionalidad', 50)->comment("Descripcion del tipo discapacidad");
            $table->string('sexo', 50)->comment("Descripcion del tipo discapacidad");
            $table->string('edad', 50)->comment("Descripcion del tipo discapacidad");
            $table->string('correo_institucional', 50)->comment("Descripcion del tipo discapacidad");
            $table->string('correo_principal', 50)->comment("Descripcion del tipo discapacidad");
            $table->string('telefono', 50)->comment("Descripcion del tipo discapacidad");
            $table->string('celular', 50)->comment("Descripcion del tipo discapacidad");
            $table->string('estado_civil', 50)->comment("Descripcion del tipo discapacidad");
            $table->string('grupo_sanguineo', 50)->comment("Descripcion del tipo discapacidad");
            
            $table->timestamps();
            $table->softDeletes()->comment('Fecha de eliminación del legajo');

            $table->foreign('documento_identidad_id')->references('id')->on('documento_identidades')->onUpdate('cascade');
            $table->foreign('info_adicional_id')->references('id')->on('documento_identidades')->onUpdate('cascade');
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
