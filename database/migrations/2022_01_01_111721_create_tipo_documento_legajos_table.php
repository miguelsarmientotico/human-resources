<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTipoDocumentoLegajosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tipo_documento_legajos', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de tipos documentos del legajo');
            $table->string('nombre', 100)->comment("Nombre del tipo de documento legajo");
            $table->string('descripcion', 250)->nullable()->comment("Descripción del tipo de documanto legajo");
            $table->char('extension', 4)->comment("Extension del tipo de documento legajo");
            $table->string('mime', 255)->comment("Mime del tipo de documanto legajo");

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
        Schema::dropIfExists('tipo_documento_legajos');
    }
}
