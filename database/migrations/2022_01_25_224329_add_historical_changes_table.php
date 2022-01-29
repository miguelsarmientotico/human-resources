<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddHistoricalChangesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('historical_changes', function (Blueprint $table) {
            $table->foreignUuid('idHistorialChanges')->comment('Identificador del id historical cambios');
            $table->id('idOrder')->comment('Identificador del orden de cambio');
            $table->string('description', 100)->comment('Descripcion de los cambios');
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['idOrder']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('historical_changes');
    }
}
