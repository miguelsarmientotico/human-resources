<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\GradoAcademico;

class GradosAcademicosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //

        Grado::create(['descripcion' => 'PRIMARIA COMPLETA','created_at' => now(), 'updated_at' => now(),]);
        Grado::create(['descripcion' => 'PRIMARIA INCOMPLETA','created_at' => now(), 'updated_at' => now(),]);
        Grado::create(['descripcion' => 'SECUNDARIA COMPLETA','created_at' => now(), 'updated_at' => now(),]);
        Grado::create(['descripcion' => 'SECUNDARIA INCOMPLETA','created_at' => now(), 'updated_at' => now(),]);
        Grado::create(['descripcion' => 'TECNICO SUPERIOR COMPLETA','created_at' => now(), 'updated_at' => now(),]);
        Grado::create(['descripcion' => 'TECNICO SUPERIOR INCOMPLETA','created_at' => now(), 'updated_at' => now(),]);
        Grado::create(['descripcion' => 'BACHILLER','created_at' => now(), 'updated_at' => now(),]);
        Grado::create(['descripcion' => 'TITULO  PROFESIONAL','created_at' => now(), 'updated_at' => now(),]);
        Grado::create(['descripcion' => 'SEGUNDA ESPECIALIDAD','created_at' => now(), 'updated_at' => now(),]);
        Grado::create(['descripcion' => 'MAESTRIA COMPLETA','created_at' => now(), 'updated_at' => now(),]);
        Grado::create(['descripcion' => 'MAESTRIA INCOMPLETA','created_at' => now(), 'updated_at' => now(),]);
        Grado::create(['descripcion' => 'DOCTORADO INCOMPLETA','created_at' => now(), 'updated_at' => now(),]);
        Grado::create(['descripcion' => 'DOCTORADO COMPLETO','created_at' => now(), 'updated_at' => now(),]);
    }
}
