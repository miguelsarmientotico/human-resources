<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePlanillasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('planillas', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador de la asistencia');
            $table->unsignedTinyInteger('patrimonio_concepto_id')->comment('Identificador del usuario');
            $table->unsignedTinyInteger('rol_informacion_documento_legajo_id')->comment('Identificador del RolInformacionDocumentoLegajos');
            $table->enum('periodo_mes_pago', ['aceptado', 'observado'])->nullable()->comment("Estado de la asistencia: tardanza, completa, incompleta");
            $table->integer('periodo_anio_pago')->comment('Identificador del RolInformacionDocumentoLegajos');
            $table->date('fecha_deposito_pago')->comment('fecha fin');

            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('rol_informacion_documento_legajo_id')->references('id')->on('rol_informacion_documento_legajos')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('planillas');
    }
}
