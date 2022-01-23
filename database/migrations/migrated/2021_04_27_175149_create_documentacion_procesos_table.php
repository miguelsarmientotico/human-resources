<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDocumentacionProcesosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('documentacion_procesos', function (Blueprint $table) {
            $table->smallIncrements('id')->comment('Identificador del registro');
            $table->unsignedTinyInteger('proceso_id')->comment('Identificador del proceso');
            $table->char('tipo_extraordinario_id',1)->nullable()->comment('Identificador del tipo de extraordinario');
            $table->unsignedTinyInteger('tipodoc_id')->comment('Identificador del tipo de documento');
            $table->boolean('estado')->default(true)->comment('Estado: activo o inactivo (true-false)');
            $table->timestamps();

            $table->foreign('proceso_id')->references('id')->on('procesos'); 
            $table->foreign('tipo_extraordinario_id')->references('id')->on('tipo_extraordinarios');
            $table->foreign('tipodoc_id')->references('id')->on('tipodocs');

            $table->index(['proceso_id', 'tipo_extraordinario_id']);
        });

        \DB::unprepared("select setval('documentacion_procesos_id_seq', (SELECT MAX(id) FROM documentacion_procesos))");

        /** INSERTAR LA DOCUMENTACION REQUERIDA POR PROCESO */
        /* \DB::statement("insert into documentacion_procesos(proceso_id, tipo_extraordinario_id, tipodoc_id, created_at, updated_at) values 
        (1,null,1,now(), now()), 
        (2,null,1,now(), now()), 
        (3,null,1,now(), now()), 
        (4,null,1,now(), now()), 
        (5,null,1,now(), now()), (7,null,1,now(), now()), (1,null,2,now(), now()), (2,null,2,now(), now()), (4,null,2,now(), now()), (5,null,2,now(), now()), (7,null,2,now(), now()), (1,null,3,now(), now()), (2,null,3,now(), now()), (4,null,3,now(), now()), (5,null,3,now(), now()), (7,null,3,now(), now()),  (2,null,4,now(), now()), (4,null,4,now(), now()), (1,null,5,now(), now()), (2,null,5,now(), now()), (3,null,5,now(), now()), (4,null,5,now(), now()), (5,null,5,now(), now()), (7,null,5,now(), now()), (7,null,6,now(), now()), (7,null,7,now(), now()), (3,'2',8,now(), now()), (3,'V',8,now(), now()), (3,'D',8,now(), now()), (3,'7',8,now(), now()), (3,'B',8,now(), now()), (3,'2',2,now(), now()), (3,'B',2,now(), now()), (3,'D',2,now(), now()), (3,'7',2,now(), now()), (3,'I',2,now(), now()), (3,'5',2,now(), now()), (3,'3',2,now(), now()), (3,'2',9,now(), now()), (3,'2',10,now(), now()), (3,'I',10,now(), now()), (3,'V',10,now(), now()), (3,'7',11,now(), now()), (3,'2',11,now(), now()), (3,'I',12,now(), now()), (3,'A',13,now(), now()), (3,'B',13,now(), now()), (3,'A',14,now(), now()), (3,'B',14,now(), now()), (3,'3',15,now(), now()), (3,'5',16,now(), now()), (3,'5',17,now(), now()), (3,'V',18,now(), now()), (3,'D',19,now(), now()), (3,'D',20,now(), now()), (3,'D',21,now(), now()), (3,'7',22,now(), now()), (3,'7',23,now(), now());"); */
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('documentacion_procesos');
    }
}
