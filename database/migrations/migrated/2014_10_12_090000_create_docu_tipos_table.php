<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDocuTiposTable extends Migration
{
    /**
     * Run the migrations.
     * php artisan migrate --path=/database/migrations/2014_10_12_090000_create_docu_tipos_table.php
     *
     * @return void
     */
    public function up()
    {
        Schema::create('docu_tipos', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador del registro');
            $table->string('desc', 25)->nullable()->comment('Nombre o descripción del tipo de documento de identidad');
            $table->string('abrev', 3)->nullable()->comment('Abreviatura del documento de identidad');
            $table->boolean('status')->default(true)->comment('activo, inactivo');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreign('docu_tipo_id')->references('id')->on('docu_tipos');
        });

        $data = \DB::connection('mysql3')->table('cpuz_docu_tipo')->select('doti_desc as desc', 'doti_abre as abrev', \DB::raw("CASE WHEN doti_esta = 'A' THEN true ELSE false END as status"))->get()->toArray();

        $data = array_map(function ($value) {
            return (array)$value;
        }, $data);

        $result = \DB::table('docu_tipos')->insert($data);
        
        if (!$result) {
            dd("No se pudo completar la migracion de docu_tipos");
        }        
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['docu_tipo_id']);
        });
        Schema::dropIfExists('docu_tipos');
    }
}
