<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ubicacion;

class UbicacionesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Ubicacion::create(['nombre'=> 'INGENIERÍAS', 'descripcion' => 'INGENIERÍAS']);
        Ubicacion::create(['nombre'=> 'SOCIALES', 'descripcion' => 'SOCIALES']);
        Ubicacion::create(['nombre'=> 'BIOMÉDICAS', 'descripcion' => 'BIOMÉDICAS']);
        Ubicacion::create(['nombre'=> 'CASA VERDE', 'descripcion' => 'CASA VERDE']);
        Ubicacion::create(['nombre'=> 'SANTA CATALINA', 'descripcion' => 'SANTA CATALINA']);
    }
}
