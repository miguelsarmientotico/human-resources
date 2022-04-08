<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $superadmin = Role::create([
            'name' => 'Superadmin',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $escalafon = Role::create([
            'name' => 'Escalafon',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        Permission::create(['name' => 'Listar Inicio', 'guard_name' => 'sanctum'])->syncRoles([$superadmin]);

        Permission::create(['name' => 'Listar Administracion', 'guard_name' => 'sanctum'])->syncRoles([$superadmin]);
        Permission::create(['name' => 'Listar Escalafon', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
        Permission::create(['name' => 'Listar Configuracion', 'guard_name' => 'sanctum'])->syncRoles([$superadmin]);
        Permission::create(['name' => 'Listar InformacionComplementaria', 'guard_name' => 'sanctum'])->syncRoles([$superadmin]);
        Permission::create(['name' => 'Listar Reportes', 'guard_name' => 'sanctum'])->syncRoles([$superadmin]);

    }
}
