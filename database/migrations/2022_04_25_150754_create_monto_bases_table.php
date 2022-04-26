<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMontoBasesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('monto_bases', function (Blueprint $table) {
          $table->tinyIncrements('id')->comment('Identificador de monto base');
            $table->string('descripcion',10)->comment('descripcion');
            $table->unsignedTinyInteger('ley_ingreso_id')->nullable()->comment('Ley Ingreso Id');

            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('ley_ingreso_id')->references('id')->on('ley_ingresos')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('monto_bases');
    }
}
