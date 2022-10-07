<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUbigeosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ubigeos', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de registro de ubigeo');
            $table->char('pais', 3)->comment('Código ubigeo del pais');
            $table->char('dpto', 2)->comment('Código ubigeo del departamento');
            $table->char('prov', 2)->comment('Código ubigeo de la provincia');
            $table->char('dist', 2)->comment('Código ubigeo del distrito');
            $table->string('description', 60)->comment('Nombre o descripción del ubigeo total');
            $table->boolean('flag_upda')->comment('paises true, ubigeos peru false');
            $table->char('ubigeo', 6)->unique()->comment('ubigeo total');
            $table->unsignedTinyInteger('parent_id')->nullable();
            $table->timestamps();
            $table->softDeletes();            

            $table->index(['pais', 'dpto', 'prov', 'dist']);
            $table->index('dist');
            $table->index('ubigeo');  
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ubigeos');
    }
}
