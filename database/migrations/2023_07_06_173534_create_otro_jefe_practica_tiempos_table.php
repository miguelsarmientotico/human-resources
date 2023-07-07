<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOtroJefePracticaTiemposTable extends Migration
{
  /**
     * Run the migrations.
     *
     * @return void
     */
  public function up()
  {
    Schema::create('otro_jefe_practica_tiempos', function (Blueprint $table) {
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
    Schema::dropIfExists('otro_jefe_practica_tiempos');
  }
}
