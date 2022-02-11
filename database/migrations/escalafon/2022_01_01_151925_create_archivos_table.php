<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateArchivosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('archivos', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador del registro de archivo');
            $table->string('path', 255)->comment('Dirección de la ruta del archivo');
            $table->string('nombre', 255)->comment("Nombre del archivo");
            $table->char('extension', 4)->comment('Extensión del archivo');
            $table->string('mime', 255)->comment('tipo de archivo');
            $table->boolean('estado')->comment("Si el archivo esta activo, o si no es utilizado");
            $table->timestamp('uploaded_at')->comment('Fecha de actualización');
            $table->unsignedTinyInteger('user_id')->comment('Identificador del usuario');
                       
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('user_id')->references('id')->on('users')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('archivos');
    }
}
