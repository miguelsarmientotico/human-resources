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
            'guard_name' => 'sanctum'
        ]);
        $administrador = Role::create([
            'name' => 'Administrador',
            'guard_name' => 'sanctum'
        ]);
        $supervisor = Role::create([
            'name' => 'Supervisor',
            'guard_name' => 'sanctum'
        ]);
        $operador = Role::create([
            'name' => 'Operador',
            'guard_name' => 'sanctum'
        ]);

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        Permission::create(['name' => 'Listar Dashboard', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $administrador, $supervisor, $operador]);

        Permission::create(['name' => 'Listar Validaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $operador]);
        Permission::create(['name' => 'Listar Busqueda', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $operador]);
        Permission::create(['name' => 'Listar Distribucion-Atenciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin]);

        Permission::create(['name' => 'Listar Atendidos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin]);
        Permission::create(['name' => 'Listar Inscritos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin]);
        Permission::create(['name' => 'Listar Generales', 'guard_name' => 'sanctum'])->syncRoles([$superadmin]);

        //Permission::create(['name' => 'Listar Usuarios', 'guard_name' => 'sanctum'])->syncRoles([$superadmin]);

        Permission::create(['name' => 'Listar Roles', 'guard_name' => 'sanctum'])->syncRoles([$superadmin]);
        Permission::create(['name' => 'Crear Roles', 'guard_name' => 'sanctum'])->syncRoles([$superadmin]);
        Permission::create(['name' => 'Mostrar Roles', 'guard_name' => 'sanctum'])->syncRoles([$superadmin]);
        Permission::create(['name' => 'Editar Roles', 'guard_name' => 'sanctum'])->syncRoles([$superadmin]);
        Permission::create(['name' => 'Eliminar Roles', 'guard_name' => 'sanctum'])->syncRoles([$superadmin]);
        Permission::create(['name' => 'Restaurar Roles', 'guard_name' => 'sanctum'])->syncRoles([$superadmin]);

        Permission::create(['name' => 'Listar Operadores', 'guard_name' => 'sanctum'])->syncRoles([$superadmin]);
        Permission::create(['name' => 'Crear Operadores', 'guard_name' => 'sanctum'])->syncRoles([$superadmin]);
        Permission::create(['name' => 'Mostrar Operadores', 'guard_name' => 'sanctum'])->syncRoles([$superadmin]);
        Permission::create(['name' => 'Editar Operadores', 'guard_name' => 'sanctum'])->syncRoles([$superadmin]);
        Permission::create(['name' => 'Eliminar Operadores', 'guard_name' => 'sanctum'])->syncRoles([$superadmin]);
        Permission::create(['name' => 'Restaurar Operadores', 'guard_name' => 'sanctum'])->syncRoles([$superadmin]);

        Permission::create(['name' => 'Listar Colegios', 'guard_name' => 'sanctum'])->syncRoles([$superadmin]);

        Permission::create(['name' => 'Listar Ubigeos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin]);

        Permission::create(['name' => 'Listar Modalidades', 'guard_name' => 'sanctum'])->syncRoles([$superadmin]);

        Permission::create(['name' => 'Listar Fases', 'guard_name' => 'sanctum'])->syncRoles([$superadmin]);;

        Permission::create(['name' => 'Listar Procesos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin]);

        Permission::create(['name' => 'Listar Escuelas', 'guard_name' => 'sanctum'])->syncRoles([$superadmin]);

        Permission::create(['name' => 'Listar Especialidades', 'guard_name' => 'sanctum'])->syncRoles([$superadmin]);

        Permission::create(['name' => 'Listar Instrumentos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin]);

        Permission::create(['name' => 'Listar Documentacion-Proceso', 'guard_name' => 'sanctum'])->syncRoles([$superadmin]);

        Permission::create(['name' => 'Listar Tipo-Documento', 'guard_name' => 'sanctum'])->syncRoles([$superadmin]);

        Permission::create(['name' => 'Listar Tipo-Extraordinario', 'guard_name' => 'sanctum'])->syncRoles([$superadmin]);

        Permission::create(['name' => 'Listar Conceptos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin]);

        Permission::create(['name' => 'Listar Concepto-Montos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin]);

        Permission::create(['name' => 'Listar Turnos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin]);

        Permission::create(['name' => 'Listar Areas', 'guard_name' => 'sanctum'])->syncRoles([$superadmin]);

        Permission::create(['name' => 'Listar Pabellones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin]);

        Permission::create(['name' => 'Listar Sedes', 'guard_name' => 'sanctum'])->syncRoles([$superadmin]);
    }
}
