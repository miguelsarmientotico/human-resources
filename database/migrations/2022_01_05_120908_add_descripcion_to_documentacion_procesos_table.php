<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDescripcionToDocumentacionProcesosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('documentacion_procesos', function (Blueprint $table) {
            $table->text('descripcion')->nullable()->comment('Descripcion del documento para subir en el proceso');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('documentacion_procesos', function (Blueprint $table) {
            $table->dropColumn('descripcion');
        });
    }
}
