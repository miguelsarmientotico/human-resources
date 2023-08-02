<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermisosEscalafonPuestoLaboralSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Permission::create([
            'name' => 'Escalafon_Legajos_PuestoLaboral Permisos',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
          ]);
          Permission::create([
            'name' => 'Escalafon_Legajos_PuestoLaboral_PuestoLaboral Permisos',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
          ]);
          Permission::create([
            'name' => 'Escalafon_Legajos_PuestoLaboral_Informacion Permisos',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
          ]);
          Permission::create([
            'name' => 'Escalafon_Legajos_PuestoLaboral_EventosLaborales Permisos',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
          ]);
          Permission::create([
            'name' => 'Escalafon_Legajos_PuestoLaboral_Ingresos Permisos',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
          ]);
          Permission::create([
            'name' => 'Escalafon_Legajos_PuestoLaboral_Planillas Permisos',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
          ]);

    }
}
