<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIngresantesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ingresantes', function (Blueprint $table) {
            $table->string('ndoc', 15)->primary();
            $table->string('nro_expediente', 6);
            $table->string('nombres', 250);
            $table->string('correo', 250)->nullable();
            $table->double('puntaje', 6, 2)->nullable();
            $table->char('cui',8)->nullable();

            $table->unique(['nro_expediente']);
            $table->unique(['cui']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ingresantes');
    }
}
