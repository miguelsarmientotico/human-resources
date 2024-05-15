<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHoraLubarPapeletasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hora_lubar_papeletas', function (Blueprint $table) {
            $table->id();
            $table->decimal('latitud', 9, 7)->comment('Latitud de la ubicación de la papeleta');
            $table->decimal('longitud', 9, 7)->comment('Longitud de la ubicación de la papeleta');
            $table->time('hora_destino')->comment('Hora de llegada a destino');
            $table->unsignedBigInteger('papeleta_id');
            $table->timestamps();
            $table->softDeletes();            
            $table->foreign('papeleta_id')->references('id')->on('papeleta')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('hora_lubar_papeletas');
    }
}
