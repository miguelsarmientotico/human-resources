<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProcesosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('procesos', function (Blueprint $table){
            $table->tinyIncrements('id')->comment('Identificador del registro');
            $table->string('descripcion', 30)->comment('Nombre o descripción del proceso');
            $table->boolean('estado')->default(true)->comment('Estado: activo o inactivo (true-false)');
            $table->timestamps();
            $table->softDeletes()->comment('Fecha de eliminación del registro');
        });

        $data = \DB::connection('mysql3')->table('adz_proceso')
            ->select('proc_id as id', 'proc_desc as descripcion', \DB::raw("CASE WHEN proc_esta = 'A' THEN true ELSE false END as estado"))
            ->orderBy('proc_id', 'ASC')
            ->get()->toArray();

        $data = array_map(function ($value) {
            return (array)$value;
        }, $data);

        $result = \DB::table('procesos')->insert($data);
        
        if (!$result) {
            dd("No se pudo completar la migración de procesos");
        }   

        Schema::create('fases', function (Blueprint $table){
            $table->tinyIncrements('id')->comment('Identificador del registro');
            $table->string('descripcion', 30)->comment('Nomre o descripción de la fases');
            $table->boolean('estado')->default(true)->comment('Estado: activo o inactivo (true-false)');
            $table->timestamps();
            $table->softDeletes()->comment('Fecha de eliminación del registro');
        });

        $data = \DB::connection('mysql3')->table('adz_fase')
            ->select('fase_id as id', 'fase_desc as descripcion', \DB::raw("CASE WHEN fase_esta = 'A' THEN true ELSE false END as estado"))
            ->orderBy('fase_id', 'ASC')
            ->get()->toArray();

        $data = array_map(function ($value) {
            return (array)$value;
        }, $data);

        $result = \DB::table('fases')->insert($data);
        
        if (!$result) {
            dd("No se pudo completar la migración de fases");
        }

        Schema::create('proceso_fases', function (Blueprint $table){
            $table->smallIncrements('id')->comment('Identificador del registro');
            $table->string('nombre', 100)->nullable()->comment('Nomre o descripción de proceso fases');
            $table->unsignedTinyInteger('proceso_id')->comment('Identificador del proceso');
            $table->unsignedTinyInteger('fase_id')->comment('Identificador de la fase');
            $table->year('anho')->comment('Año del proceso fase');
            $table->boolean('activo')->default(false)->comment('Proceso activo?');
            $table->boolean('activo_insc')->default(false)->comment('Proceso activo para inscripciones?');
            $table->boolean('activo_reg')->default(false)->comment('Proceso activo para registros?');
            $table->boolean('cambios')->default(false);
            $table->boolean('inacti_insc_cpu',1)->nullable()->default(false);
            $table->boolean('inacti_insc_ext',1)->nullable()->default(false);
            $table->boolean('inacti_insc_ord',1)->default(false);
            $table->boolean('inacti_insc_fil',1)->default(false);

            $table->foreign('proceso_id')->references('id')->on('procesos');
            $table->foreign('fase_id')->references('id')->on('fases');
            $table->unique(['anho','proceso_id', 'fase_id']);
        });

        $data = \DB::connection('mysql3')->table('adr_proc_fase')
            ->select('prfa_id as id',                 
                'proc_id as proceso_id',
                'fase_id as fase_id',
                'anho_proc as anho', 
                \DB::raw("CASE WHEN prfa_acti = '1' THEN true ELSE false END as activo"),
                \DB::raw("CASE WHEN prfa_acti_insc = '1' THEN true ELSE false END as activo_insc"),
                \DB::raw("CASE WHEN prfa_acti_regi = '1' THEN true ELSE false END as activo_reg"),
                \DB::raw("CASE WHEN prfa_camb = '1' THEN true ELSE false END as cambios"),
                \DB::raw("CASE WHEN prfa_inacti_insc_cpu = '1' THEN true ELSE false END as inacti_insc_cpu"),
                \DB::raw("CASE WHEN prfa_inacti_insc_ext = '1' THEN true ELSE false END as inacti_insc_ext"),
                \DB::raw("CASE WHEN prfa_inacti_insc_ord = '1' THEN true ELSE false END as inacti_insc_ord"),
                \DB::raw("CASE WHEN prfa_inacti_insc_fil = '1' THEN true ELSE false END as inacti_insc_fil"),
            )
            ->orderBy('prfa_id', 'ASC')
            ->get()->toArray();

        $data = array_map(function ($value) {
            return (array)$value;
        }, $data);

        $result = \DB::table('proceso_fases')->insert($data);
        
        if (!$result) {
            dd("No se pudo completar la migración de proceso fases");
        }       

        \DB::unprepared("select setval('proceso_fases_id_seq', (SELECT MAX(id) FROM proceso_fases))");        
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('proceso_fases');
        Schema::dropIfExists('procesos');
        Schema::dropIfExists('fases');
        
    }
}
