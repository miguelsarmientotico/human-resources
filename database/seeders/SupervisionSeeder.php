<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class SupervisionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $supervisor = Role::where('name','Supervisor')->where('guard_name','sanctum')->first();
        
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        Permission::create(['name' => 'Supervisar Inscripciones', 'guard_name' => 'sanctum'])->syncRoles($supervisor);
        Permission::create(['name' => 'Supervisar Postulantes', 'guard_name' => 'sanctum'])->syncRoles($supervisor);
        Permission::create(['name' => 'Actualizar Postulantes', 'guard_name' => 'sanctum'])->syncRoles($supervisor);
        Permission::create(['name' => 'Actualizar Inscripciones', 'guard_name' => 'sanctum'])->syncRoles($supervisor);
        Permission::create(['name' => 'Eliminar Inscripciones', 'guard_name' => 'sanctum'])->syncRoles($supervisor);
        Permission::create(['name' => 'Eliminar Postulantes', 'guard_name' => 'sanctum'])->syncRoles($supervisor);
        Permission::create(['name' => 'Eliminar Usuarios', 'guard_name' => 'sanctum'])->syncRoles($supervisor);
    }
}
