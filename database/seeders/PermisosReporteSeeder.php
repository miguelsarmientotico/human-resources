<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermisosReporteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //Permission::create([
            //'name' => 'Listar Reporte',
            //'guard_name' => 'sanctum',
            //'created_at' => now(),
            //'updated_at' => now(),
        //]);
        Permission::create([
            'name' => 'Reporte Reporte',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Listar Reporte_General',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Seleccionar_Categoria Reporte_General',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Descargar_Reporte Reporte_General',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Descargar Reporte_General',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Buscar Reporte_General',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
