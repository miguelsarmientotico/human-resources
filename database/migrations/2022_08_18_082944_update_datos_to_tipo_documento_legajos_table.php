<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateDatosToTipoDocumentoLegajosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        \DB::statement("ALTER TABLE tipo_documento_legajos ALTER COLUMN extension DROP NOT NULL");
        \DB::statement("ALTER TABLE tipo_documento_legajos ALTER COLUMN mime DROP NOT NULL");
        Schema::table('tipo_documento_legajos', function (Blueprint $table) {
            $table->tinyInteger('generar')->nullable()->comment('Generacion de Documentos');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tipo_documento_legajos', function (Blueprint $table) {
            //
        });
    }
}
