<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInscripcionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inscripciones', function (Blueprint $table) {
            $table->id()->comment('Identificador del registro');
            $table->unsignedInteger('postulante_id')->comment('Identificador del postulante');
            $table->unsignedSmallInteger('proceso_fase_id')->comment('Identificador del proceso fase');
            $table->unsignedTinyInteger('proceso_fase_aula_id')->nullable()->comment('Identificador del proceso fase aula');
            $table->string('nro_expediente', 6)->nullable()->comment('Níumero del expediente generado por el sistema');
            $table->string('codigo_web', 6)->comment('Código web generado por el sistema');
            $table->char('nues', 3)->comment('Código de la escuela');
            $table->char('numesp',2)->nullable()->comment('Código de la especialidad');
            $table->unsignedTinyInteger('instrumento_id')->nullable()->comment('Identificador del instrumento');
            $table->char('sede', 1)->default('A')->comment('Sede del examen'); // A: arequipa
            $table->char('tipo_extraordinario_id', 1)->nullable()->comment('Identificador del tipo de extraordinario');
            $table->char('estado',1)->default('1')->comment('1 preinscrito(defecto), 2 cuando paga en el banco, 3 completamente inscrito, ceprunsa -> tiene que seleccionar aula, 4 anulado, 5 Preinscripción aceptada, 6 no ingresante, 7 ingresante, 8 reasignacion, 9 descarga de carnet');
            $table->char('esta_segu',1)->default('3');
            $table->string('nro_resolucion', 250)->nullable()->comment('Número de resolución de retiro del proceso fase');
            $table->timestamps();
            $table->timestamp('finished_at')->nullable()->comment('Fecha de finalización de la inscripción');
            $table->unsignedSmallInteger('cuenta_id')->nullable()->comment('Identificador de la cuenta');
            $table->string('subtipo',200)->nullable();
            
            $table->foreign('postulante_id')->references('id')->on('postulantes');
            //$table->foreign('nues')->references('nues')->on('actescu');
            $table->foreign('tipo_extraordinario_id')->references('id')->on('tipo_extraordinarios');
            $table->foreign('proceso_fase_id')->references('id')->on('proceso_fases');

            //$table->foreign(['nues','numesp'])->references(['nues', 'numesp'])->on('especialidades');
            //->whereNotNull('numesp');

            $table->unique(['postulante_id', 'proceso_fase_id']);
        });

        Schema::create('inscripcion_2carreras', function (Blueprint $table) {
            $table->unsignedBigInteger('inscripcion_id')->primary()->comment('Identificador de la inscripción');
            $table->char('nues', 3)->comment('Código de la escuela');
            $table->char('numesp',2)->nullable()->comment('Código de la especialidad');
            $table->unsignedTinyInteger('instrumento_id')->nullable()->comment('Identificador del instrumento');

            $table->foreign('inscripcion_id')->references('id')->on('inscripciones');
            //$table->foreign('nues')->references('nues')->on('actescu');
        });

        //\DB::statement("alter table inscripcion_2carreras add foreign key (nues, numesp) references actespe(nues, numesp);");
        //\DB::statement("alter table inscripciones add foreign key (nues, numesp) references actespe(nues, numesp);");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inscripcion_2carreras');
        Schema::dropIfExists('inscripciones');
    }
}
