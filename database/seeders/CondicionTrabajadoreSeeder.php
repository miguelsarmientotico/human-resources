<?php

namespace Database\Seeders;
use App\Models\CondicionTrabajador;
use Illuminate\Database\Seeder;

class CondicionTrabajadoreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        CondicionTrabajador::create([
            'nombre' => 'Administrativo Nombrado',
            'descripcion' => 'Administrativo Nombrado',
            'tipo_trabajador_id' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        CondicionTrabajador::create([
            'nombre' => 'Contrato Administrativo de Servicios (CAS)',
            'descripcion' => 'Contrato Administrativo de Servicios (CAS)',
            'tipo_trabajador_id' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        CondicionTrabajador::create([
            'nombre' => 'Contrato A Plazo Fijo',
            'descripcion' => 'Contrato A Plazo Fijo',
            'tipo_trabajador_id' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        CondicionTrabajador::create([
            'nombre' => 'Docente Contratado',
            'descripcion' => 'Docente Contratado',
            'tipo_trabajador_id' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        CondicionTrabajador::create([
            'nombre' => 'Docente Nombrado',
            'descripcion' => 'Docente Nombrado',
            'tipo_trabajador_id' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        CondicionTrabajador::create([
            'nombre' => 'Docente Extraordinario',
            'descripcion' => 'Docente Extraordinario',
            'tipo_trabajador_id' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

    }
}
