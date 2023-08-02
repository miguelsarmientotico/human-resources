<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDocenteContratadoModalidadsTable extends Migration
{
  /**
     * Run the migrations.
     *
     * @return void
     */
  public function up()
  {
    Schema::create('docente_contratado_modalidades', function (Blueprint $table) {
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
    Schema::dropIfExists('docente_contratado_modalidades');
  }
}
