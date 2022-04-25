<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUbicacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ubicaciones', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de la ubicacion');
            $table->string('nombre', 100)->comment("nombre de la ubicacion");
            $table->string('descripcion', 100)->comment("nombre de la ubicacion");
            $table->unsignedTinyInteger('parent_id')->nullable()->comment("Identificador de parent_id de la ubicacion");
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
        Schema::dropIfExists('ubicaciones');
    }
}
