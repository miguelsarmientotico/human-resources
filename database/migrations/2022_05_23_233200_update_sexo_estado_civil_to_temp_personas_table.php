<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateSexoEstadoCivilToTempPersonasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

      Schema::table('temp_personas', function (Blueprint $table) {
        $table->enum('sexo', ['Masculino', 'Femenino'])->nullable()->comment('Sexo de la persona');
        $table->enum('estado_civil', ['Soltero', 'Casado', 'Divorciado', 'Conviviente', 'Viudo'])->nullable()->comment('Estado Civil de la persona');
      });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('temp_personas', function (Blueprint $table) {
        });
    }
}
