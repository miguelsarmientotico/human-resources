<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTipoExtraordinariosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tipo_extraordinarios', function (Blueprint $table) {
            $table->char('id', 1)->comment('Identificador del registro');
            $table->string('descripcion',100)->comment('Nombre o descripción de los tipos de extraordinario');
            $table->boolean('estado')->comment('activo, inactivo');
            $table->timestamps();

            $table->primary('id');
        });

        $data = \DB::connection('mysql3')->table('cpuz_extraord')                                  
                    ->select('extr_id as id', 'extr_desc as descripcion', 
                        \DB::raw("CASE WHEN extr_esta = 'A' THEN true ELSE false END as estado"),
                        'extr_freg as created_at',
                        \DB::raw("NOW() as updated_at")                    
                    )
                    ->orderBy('extr_id', 'ASC') //obs: últimos ids no son correlativos
                    ->get()->toArray();

        $data = array_map(function ($value) {
            return (array)$value;
        }, $data);

        $result = \DB::table('tipo_extraordinarios')->insert($data);
        
        if (!$result) {
            dd("No se pudo completar la migracion de tipo extraordinarios");
        }   
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tipo_extraordinarios');
    }
}
