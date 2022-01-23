<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAulaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('turnos', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador del Registro');
            $table->string('descripcion', 100)->comment('Nombre o descripción del turno');
            $table->time('hora_inicio', $precision = 0)->nullable()->comment('Hora de inicio del turno');
            $table->time('hora_fin', $precision = 0)->nullable()->comment('Hora del fin del turno');
            $table->boolean('estado')->default(true)->comment('Estado: activo o inactivo (true-false)');
            $table->timestamps();
            $table->softDeletes();

        });

        $data = \DB::connection('mysql3')->table('cpuz_turno')                    
                    ->select('turn_desc as descripcion', 
                        \DB::raw("CASE WHEN turn_esta = '1' THEN true ELSE false END as estado"),
                        \DB::raw("NOW() as created_at"),
                        \DB::raw("NOW() as updated_at")
                    )
                    ->orderBy('turn_id', 'ASC')
                    ->get()->toArray();
        
        $data = array_map(function ($value) {
            return (array)$value;
        }, $data);

        $result = \DB::table('turnos')->insert($data);
        
        if (!$result) {
            dd("No se pudo completar la migracion de turnos");
        }
        
        Schema::create('sedes', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador del Registro');
            $table->string('descripcion', 100)->comment('Nombre o descripción de la sede');
            $table->boolean('estado')->default(true)->comment('Estado: activo o inactivo (true-false)');
            $table->timestamps();
            $table->softDeletes();
        });
        
        /* INSERTAR LAS SEDES */
        \DB::statement("insert into sedes(descripcion, created_at, updated_at) values 
            ('Sede Central', now(), now()), 
            ('Sede Ingenierías', now(), now()),
            ('Sede Biomédicas', now(), now()), 
            ('Sede Sociales', now(), now()),
            ('Sede Mollendo', now(), now()),
            ('Sede Pedregal', now(), now()), 
            ('Sede Camana', now(), now());");

        Schema::create('areas', function (Blueprint $table){
            $table->tinyIncrements('id')->comment('Identificador del Registro');
            $table->string('descripcion', 30)->comment('Nombre o descripción del area');
            $table->boolean('estado')->default(true)->comment('Estado: activo o inactivo (true-false)');
            $table->timestamps();
            $table->softDeletes();

        });
        
        /* INSERTAR LAS AREAS */
        \DB::statement("insert into areas(descripcion, created_at, updated_at) values 
            ('Ingenierías', now(), now()), 
            ('Biomédicas', now(), now()), 
            ('Sociales', now(), now());");

        Schema::create('pabellones', function (Blueprint $table){
            $table->tinyIncrements('id')->comment('Identificador del Registro');
            $table->unsignedTinyInteger('area_id')->comment('Identificador del area');
            $table->unsignedTinyInteger('sede_id')->nullable()->comment('Identificador de la sede');
            $table->unsignedTinyInteger('turno_id')->comment('Identificador del turno');
            $table->string('descripcion', 30)->comment('Nombre o descripción del pabellón');
            $table->boolean('estado')->default(true)->comment('Estado: activo o inactivo (true-false)');
            $table->timestamps();
            $table->softDeletes();


            $table->foreign('area_id')->references('id')->on('areas');
            $table->foreign('sede_id')->references('id')->on('sedes');
            $table->foreign('turno_id')->references('id')->on('turnos');
        });

        Schema::create('aulas', function (Blueprint $table){
            $table->tinyIncrements('id')->comment('Identificador del Registro');
            $table->unsignedTinyInteger('turno_id')->comment('Identificador del turno');
            $table->unsignedTinyInteger('sede_id')->nullable()->comment('Identificador de la sede');
            $table->unsignedTinyInteger('area_id')->comment('Identificador del area');
            $table->unsignedTinyInteger('pabellon_id')->comment('Identificador del pabellón');
            $table->string('nombre', 100)->comment('Nombre o descripción del aula');
            $table->integer('capacidad_maxima')->comment('Cantidad máxima de personas por aula');
            $table->timestamps();

            $table->foreign('turno_id')->references('id')->on('turnos');
            $table->foreign('sede_id')->references('id')->on('sedes');
            $table->foreign('area_id')->references('id')->on('areas');
            $table->foreign('pabellon_id')->references('id')->on('pabellones');
        });

        Schema::create('proceso_fase_aulas', function (Blueprint $table){
            $table->tinyIncrements('id')->comment('Identificador del Registro');
            $table->unsignedSmallInteger('proceso_fase_id')->comment('Identificador del proceso fase');
            $table->unsignedTinyInteger('aula_id')->comment('Identificador del aula');
            $table->integer('capacidad')->comment('Cantidad de personas por aula');
            $table->timestamps();
            $table->softDeletes()->comment('Fecha de eliminación del registro');

            $table->foreign('proceso_fase_id')->references('id')->on('proceso_fases');
            $table->foreign('aula_id')->references('id')->on('aulas');
        });

        Schema::table('inscripciones', function (Blueprint $table) {
            $table->foreign('proceso_fase_aula_id')->references('id')->on('proceso_fase_aulas');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('aula');
        Schema::dropIfExists('pabellones');
        Schema::dropIfExists('turnos');
        Schema::dropIfExists('areas');
        Schema::dropIfExists('sedes');
        Schema::table('inscripciones', function (Blueprint $table) {
            $table->dropForeign(['proceso_fase_aula_id']);
        });
        Schema::dropIfExists('proceso_fase_aulas');
    }
}
