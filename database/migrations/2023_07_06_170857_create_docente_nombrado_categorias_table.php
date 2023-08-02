<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDocenteNombradoCategoriasTable extends Migration
{
  /**
     * Run the migrations.
     *
     * @return void
     */
  public function up()
  {
    Schema::create('docente_nombrado_categorias', function (Blueprint $table) {
      $table->id();
      $table->string('codigo');
      $table->string('concepto');
      $table->timestamps();
      $table->softDeletes();            
    });
  }

  /**
     * Reverse the migrations.
     *
     * @return void
     */
  public function down()
  {
    Schema::dropIfExists('docente_nombrado_categorias');
  }
}
