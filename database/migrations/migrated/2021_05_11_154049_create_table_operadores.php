<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableOperadores extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('operadores', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary()->comment('Identificador del registro');
            $table->boolean('is_admin')->default(false)->comment('Es administrador del sistema? true, false');
            $table->boolean('is_supervisor')->default(false)->comment('Es supervisor del personal que revisa expedientes? true, false');
            $table->unsignedTinyInteger('supervisor_id')->nullable()->comment('Identificador del supervisor asignado');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('operadores');
    }
}
