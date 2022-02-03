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
            $table->id();
            $table->foreign('documento_identidad_id')->references('id')->on('documento_identidades')->comment("Id de los documentos de identidad ");
            $table->string('nombres')->comment("nombre");
            $table->string('apellido_paterno')->comment("apellido paterno");
            $table->string('apellido_materno')->comment("apellido materno");
            $table->foreign('info_adicional_id')->references('id')->on('info_adicionales')->comment("Id de la info adicional ");
            $table->string('nacionalidad')->comment("nacionalidad");
            $table->string('sexo')->comment("sexo");
            $table->string('edad')->comment("edad");
            $table->string('correo_institucional')->comment("correo institucional");
            $table->string('correo_principal')->comment("correo principal");
            $table->string('telefono')->comment("telefono");
            $table->string('celular')->comment("celular");
            $table->string('estado_civil')->comment("estado civil");
            $table->string('grupo_sanguineo')->comment("grupo sanguineo");
            $table->timestamps();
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
