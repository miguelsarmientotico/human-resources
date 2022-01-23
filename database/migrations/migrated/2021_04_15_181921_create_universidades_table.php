<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUniversidadesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('universidades', function (Blueprint $table) {
            $table->tinyIncrements('id')->comment('Identificador del registro');
            $table->char('tipo', 1)->comment('nacional:1, privada:2');
            $table->string('nombre', 150)->comment('Nombre o descripción de la universidad');   
            $table->date('fecha_creacion')->comment('Fecha de creación del registro');   
            $table->boolean('status')->default(true)->comment('activo, inactivo(true, false)');
            $table->timestamps();
            $table->unsignedSmallInteger('cuenta_id')->nullable()->comment('Identificador de la cuenta');
        });

        $data = \DB::connection('mysql3')->table('universidad')                                  
                    ->select('univ_tipo as tipo', 'univ_nomb as nombre', 'univ_fcre as fecha_creacion', 
                        \DB::raw("CASE WHEN esta_id = 'A' THEN true ELSE false END as status"),
                        'univ_freg as created_at',
                        \DB::raw("NOW() as updated_at") 
                        //obs: falta determinar cuenta_id
                    )
                    ->orderBy('univ_id', 'ASC') //obs: últimos ids no son correlativos
                    ->get()->toArray();
        
        $data = array_map(function ($value) {
            return (array)$value;
        }, $data);

        $result = \DB::table('universidades')->insert($data);
        
        if (!$result) {
            dd("No se pudo completar la migracion de universidades");
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('universidades');
    }
}
