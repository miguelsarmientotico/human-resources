<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHistorialDeclaracionJuradasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('historial_declaracion_juradas', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('validacion_id');
            $table->text('session');
            $table->text('declaracion_jurada');
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('validacion_id')->references('id')->on('validaciones')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('historial_declaracion_juradas');
    }
}
