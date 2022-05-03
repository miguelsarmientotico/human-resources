<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveUbicacionCategoriaCargoToInformacionRolesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('informacion_roles', function (Blueprint $table) {
            
          $table->dropColumn('cargo_laboral_id');
          $table->dropColumn('tipo_categoria_id');
          $table->unsignedTinyInteger('ley_ingreso_id')->nullable()->comment('Ley de Ingreso');
          $table->foreign('ley_ingreso_id')->nullable()->references('id')->on('ley_ingresos')->onUpdate('cascade');
          
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('informacion_roles', function (Blueprint $table) {

            $table->unsignedTinyInteger('cargo_laboral_id')->comment('Identificador de carga laboral');
            $table->unsignedTinyInteger('tipo_categoria_id')->comment('Identificador de categoría');
            $table->foreign('tipo_categoria_id')->references('id')->on('tipo_categorias')->onUpdate('cascade');
            $table->foreign('cargo_laboral_id')->references('id')->on('cargo_laborales')->onUpdate('cascade');
          $table->dropColumn('ley_ingreso_id');

        });
    }
}
