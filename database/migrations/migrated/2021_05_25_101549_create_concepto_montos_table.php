<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConceptoMontosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('concepto_montos', function (Blueprint $table) {
            $table->smallIncrements('id')->comment('Identificador del registro');
            $table->unsignedTinyInteger('proceso_id')->comment('Identificador del proceso');
            $table->char('tipo_postulante',1)->nullable()->comment('Tipo de postulante');
            $table->char('tipo_colegio',1)->nullable()->comment('1: nacional, 2: parroquial, 3: particular');
            $table->unsignedTinyInteger('concepto_id')->comment('Identificador del concepto');
            $table->double('monto', 6, 2)->comment('Monto del concepto');
            $table->boolean('estado')->default(true)->comment('Estado: activo o inactivo (true-false)');
            $table->softDeletes();

            $table->foreign('proceso_id')->references('id')->on('procesos');
            $table->foreign('concepto_id')->references('id')->on('conceptos');

            $table->index(['proceso_id', 'tipo_postulante', 'tipo_colegio']);
        });

        /* \DB::statement("insert into concepto_montos(proceso_id, tipo_postulante, tipo_colegio, concepto_id, monto, estado) values (1,null,1,1,126.00, true), (1,null,2,1,176.00, true), (1,null,3,1,276.00, true), (5,null,1,1,126.00, true),(5,null,2,1,176.00, true), (5,null,3,1,276.00, true),(2,null,1,1,150.00, true),(2,null,2,1,200.00, true), (2,null,3,1,250.00, true),(2,null,1,2,100.00, true),(2,null,2,2,100.00, true), (2,null,3,2,100.00, true),(2,null,1,3,250.00, true),(2,null,2,3,300.00, true), (2,null,3,3,350.00, true),(2,null,1,4,250.00, true),(2,null,2,4,300.00, true), (2,null,3,4,350.00, true),
            (4,null,1,1,150.00, true),(4,null,2,1,200.00, true), (4,null,3,1,250.00, true),(4,null,1,2,100.00, true),(4,null,2,2,100.00, true), (4,null,3,2,100.00, true),(4,null,1,3,250.00, true),(4,null,2,3,300.00, true), (4,null,3,3,350.00, true),(4,null,1,4,250.00, true),(4,null,2,4,300.00, true), (4,null,3,4,350.00, true),
            (3,'2','1',1,126.00, true),(3,'2','1',1,200.00, true),(3,'2','2',1,176.00, true),(3,'2','2',1,200.00, true),(3,'2','3',1,276.00, true),(3,'2','3',1,200.00, true),
            (3,'7','1',1,126.00, true),(3,'7','1',1,200.00, true),(3,'7','2',1,176.00, true),(3,'7','2',1,200.00, true),(3,'7','3',1,276.00, true),(3,'7','3',1,200.00, true),
            (3,'D','1',1,126.00, true),(3,'D','1',1,200.00, true),(3,'D','2',1,176.00, true),(3,'D','2',1,200.00, true),(3,'D','3',1,276.00, true),(3,'D','3',1,200.00, true),
            (3,'V','1',1,126.00, true),(3,'V','1',1,200.00, true),(3,'V','2',1,176.00, true),(3,'V','2',1,200.00, true),(3,'V','3',1,276.00, true),(3,'V','3',1,200.00, true),
            (3,'3', null, 1, 626.00, true),(3,'5', null,1,526.00, true),(3,'B',null,1,276.00, true),(3,'B',null,2,200.00, true),(3,'I',null,1,276.00, true),(3,'I',null,2,200.00, true),(3,'A',null,1,526.00, true),(3,'4',null,1,251.00, true);"); */
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('concepto_montos');
    }
}
