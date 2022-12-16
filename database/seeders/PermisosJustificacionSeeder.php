<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermisosJustificacionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {           
        //CRUD Justificaciones
        Permission::create(['name' => 'Listar Justificaciones', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'Crear Justificaciones', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'Mostrar Justificaciones', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'Editar Justificaciones', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'Eliminar Justificaciones', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'Restaurar Justificaciones', 'guard_name' => 'sanctum']);
    }
}
