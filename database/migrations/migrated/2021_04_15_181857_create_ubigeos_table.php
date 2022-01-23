<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUbigeosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ubigeos', function (Blueprint $table) {
            $table->mediumIncrements('id')->comment('Identificador del registro');
            $table->char('pais', 3)->comment('Código ubigeo del pais');
            $table->char('dpto', 2)->comment('Código ubigeo del departamento');
            $table->char('prov', 2)->comment('Código ubigeo de la provincia');
            $table->char('dist', 2)->comment('Código ubigeo del distrito');
            $table->string('description', 60)->comment('Nombre o descripción del ubigeo total');
            $table->boolean('flag_upda')->comment('Ubigeo actualizado?');
            $table->char('ubigeo', 6)->unique()->comment('ubigeo total');
            $table->unsignedInteger('parent_id')->nullable();


            $table->index(['pais', 'dpto', 'prov', 'dist']);
            //$table->index(['dpto', 'prov', 'dist']);
            $table->index('dist');
            $table->index('ubigeo');        
        });

        $data = \DB::connection('mysql3')->table('cpuz_ubigeo')
                    ->where(\DB::raw("CONCAT(ubig_dpto, ubig_prov, ubig_dist )"), '<>', '000000')  
                    ->orWhere('ubig_desc', 'PERU')             
                    ->select('ubig_pais as pais', 'ubig_dpto as dpto', 'ubig_prov as prov', 'ubig_dist as dist', 'ubig_desc as description', 'flag_upda', \DB::raw('CONCAT(ubig_dpto, ubig_prov, ubig_dist) AS ubigeo'))->get()->toArray();

        $data = array_map(function ($value) {
            return (array)$value;
        }, $data);
        
        $result = \DB::table('ubigeos')->insert($data);
        
        $data_paises = \DB::connection('mysql3')->table('cpuz_ubigeo')
                    ->where(\DB::raw("CONCAT(ubig_dpto, ubig_prov, ubig_dist )"), '000000')  
                    ->where('ubig_desc', '<>', 'PERU')             
                    ->select('ubig_pais as pais', 'ubig_dpto as dpto', 'ubig_prov as prov', 'ubig_dist as dist', 'ubig_desc as description', 'flag_upda', \DB::raw('CONCAT(ubig_dpto, ubig_prov, ubig_dist) AS ubigeo'))->get()->toArray();
     
        $data_paises = array_map(function ($value, $key) {
            $value->ubigeo = '000' . ($key + 100);

            return (array)$value;
        }, $data_paises, array_keys($data_paises));

           
        $result = \DB::table('ubigeos')->insert($data_paises);
        
        if (!$result) {
            dd("No se pudo completar la migracion de ubigeos");
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ubigeos');
    }
}
