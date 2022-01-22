<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

//Para volver a correr solo esta migracion ejecutar en el terminal:
//php artisan migrate:rollback --path=/database/migrations/2021_04_15_181889_create_colegios_table.php
//php artisan migrate --path=/database/migrations/2021_04_15_181889_create_colegios_table.php
class CreateColegiosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('colegios', function (Blueprint $table) {
            $table->char('codigo', 4)->primary()->comment('Código del colegio');
            $table->string('nombre', 60)->comment('Nombre o descripción del colegio');
            $table->char('tipo', 1)->comment('1:nacional, 2:paraestatal, 3:particular');
            $table->string('nivel', 4)->nullable();
            $table->string('pais', 3)->nullable()->comment('País del colegio');
            $table->char('ubig_dire_id', 6)->comment('Identificador del ubigeo de la ubicacion del colegio');
            $table->timestamps();
            $table->unsignedSmallInteger('cuenta_id')->nullable()->comment('Identificador de la cuenta');
            $table->softDeletes();            

            $table->foreign('ubig_dire_id')->references('ubigeo')->on('ubigeos');
        });

        $data = \DB::connection('mysql3')->table('colegio')                
                    ->select('cole_id as codigo', 'cole_nomb as nombre', 'cole_tipo as tipo', 
                        'cole_nive as nivel', 'cole_pais as pais', 'ubig_dire as ubig_dire_id', 'cole_freg as created_at', 'cole_fmod as updated_at')->get()->toArray();
        
        $data = array_map(function ($value) {
            return (array)$value;
        }, $data);

        $result = \DB::table('colegios')->insert($data);
        
        if (!$result) {
            dd("No se pudo completar la migracion de colegios");
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('colegios');
    }
}
