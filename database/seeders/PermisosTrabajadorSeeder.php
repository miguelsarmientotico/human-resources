<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermisosTrabajadorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //Permission::create([
            //'name' => 'Listar Trabajador',
            //'guard_name' => 'sanctum',
            //'created_at' => now(),
            //'updated_at' => now(),
        //]);
        Permission::create([
            'name' => 'Datos_Personales Trabajador',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Crear_Datos_Personales Trabajador_Datos_Personales_Documento_Identidad',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Editar_Datos_Personales Trabajador_Datos_Personales_Documento_Identidad',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Crear_Documento_Identidad Trabajador_Datos_Personales_Documento_Identidad',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Crear Trabajador_Datos_Ubicaciones',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Editar Trabajador_Datos_Ubicaciones',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Crear_Idiomas Trabajador_Idiomas/Discapacidades',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Editar_Idiomas Trabajador_Idiomas/Discapacidades',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Crear_Discapacidades Trabajador_Idiomas/Discapacidades',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Editar_Discapacidades Trabajador_Idiomas/Discapacidades',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Crear Trabajador_Estudios_Realizados',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Editar Trabajador_Estudios_Realizados',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Crear Trabajador_Datos_Familiares',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Editar Trabajador_Datos_Familiares',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Crear Trabajador_Datos_Vacunacion',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Editar Trabajador_Datos_Vacunacion',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
