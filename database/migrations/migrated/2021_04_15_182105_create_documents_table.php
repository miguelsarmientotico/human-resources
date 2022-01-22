<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDocumentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('archivos', function (Blueprint $table) {
            $table->id()->comment('Identificador del registro');
            $table->unsignedBigInteger('user_id')->comment('Identificador del usuario');
            $table->char('ext', 4)->comment('Extensión del archivo');
            $table->string('mime', 191)->comment('tipo de archivo');
            $table->string('path', 255)->comment('Dirección de la ruta del archivo');
            $table->boolean('unlinked')->default(true)->comment('link al archivo true o false');
            $table->timestamp('uploaded_at')->comment('Fecha de actualización');

            $table->foreign('user_id')->references('id')->on('users');
            $table->index(['user_id']);
        });

        Schema::create('tipodocs', function (Blueprint $table) {
            $table->tinyIncrements('id');
            $table->string('titulo', 100);
            $table->text('descripcion')->nullable();
            $table->string('ext_permitida', 10);
            $table->softDeletes();
        });
        
        Schema::create('documents', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedBigInteger('inscripcion_id');
            $table->string('docname', 50)->nullable();
            $table->unsignedTinyInteger('tipodoc_id');
            $table->unsignedBigInteger('archivo_id');
            $table->boolean('verificado',1)->default(false);
            $table->boolean('estado')->default(true);
            $table->timestamps();
            $table->unsignedSmallInteger('cuenta_id')->nullable();

            $table->foreign('inscripcion_id')->references('id')->on('inscripciones');   
            $table->foreign('tipodoc_id')->references('id')->on('tipodocs'); 
            $table->foreign('archivo_id')->references('id')->on('archivos');
        });

        /** INSERTAR LOS TIPOS DE DOCUMENTOS */
        \DB::statement("insert into tipodocs(titulo, ext_permitida) values ('Fotografia', 'jpg'), ('Documento Nacional de Identidad', 'pdf'),('Certificado de Estudios o Constancia de Logros ', 'pdf'),('Declaracion Jurada Pago Pensiones', 'pdf'),('Declaracion Requisitos Tecnicos', 'pdf'),('Declaracion de Salud', 'pdf'),('Ficha Sisfoh', 'pdf'),('Certificado de Estudios o Constancia de Logros', 'pdf'), ('Cuadro de Orden de Mérito', 'pdf'),('Declaración Jurada de no haber hecho uso de este derecho en otra institución', 'pdf'),('Constancia original de haber egresado de un COAR', 'pdf'),('Constancia de Bachillerato Internacional', 'pdf'),('Carné de Extranjería, Pasaporte o Cédula de Identidad', 'pdf'),('Certificado Consular', 'pdf'),('Grado Académico de Bachiller o Título Profesional', 'pdf'),('Certificado de Estudios Universitario', 'pdf'),('Constancia Vigente de matrícula', 'pdf'),('Certificado del Consejo de Reparaciones', 'pdf'),('Certificado de inscripción en el Registro Nacional de Personas con Discapacidad', 'pdf'),('Carné de CONADIS', 'pdf'),('Certificado Psicológico', 'pdf'),('Constancia Oficial certificada de Deportista Calificado o Calificado de Alto Nivel', 'pdf'),('Constancia Oficial de no haber sido sancionado por falta grave o actitudes antideportivas', 'pdf');");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('documents');
        Schema::dropIfExists('archivos');
        Schema::dropIfExists('tipodocs');
    }
}
