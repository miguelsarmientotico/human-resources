<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class InstrumentoMusical extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('instrumentos', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador del registro');
            $table->char('siglas', 2)->comment('Siglas de los instrumentos');
            $table->string('nombre', 100)->comment('Nombre o descripción del instrumento');
        });

        $data = \DB::connection('mysql3')->table('instr_musicales')                                  
                    ->select('im_id as id', 'im_abr as siglas', 'im_nomb as nombre')
                    ->orderBy('im_id', 'ASC')
                    ->get()->toArray();

        $data = array_map(function ($value) {
            return (array)$value;
        }, $data);

        $result = \DB::table('instrumentos')->insert($data);
        
        if (!$result) {
            dd("No se pudo completar la migracion de instrumentos");
        }   

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('instrumentos');
    }
}
