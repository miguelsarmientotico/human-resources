<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePatrimonioConceptosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('patrimonio_conceptos', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de PatrimonioConceptos');
            $table->string('descripcion', 255)->comment('Descripcion del PatrimonioConcepto');
            $table->decimal('monto', 8, 2)->nullable()->comment('monto del patrimonio');
            $table->double('razon', 8, 2)->nullable()->comment('razon del patrimonio');
            $table->unsignedTinyInteger('tipo_movimiento_id')->comment('Identificador del tipo de movimiento');
            $table->unsignedTinyInteger('documento_patrimonio_concepto_id')->comment('Identificador del documento patrimonio concepto');

            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('tipo_movimiento_id')->references('id')->on('tipo_movimientos')->onUpdate('cascade');
            $table->foreign('documento_patrimonio_concepto_id')->references('id')->on('documento_patrimonio_conceptos')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('patrimonio_conceptos');
    }
}
