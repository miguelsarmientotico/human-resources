<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermisosValidacionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //Permission::create([
            //'name' => 'Listar Validaciones',
            //'guard_name' => 'sanctum',
            //'created_at' => now(),
            //'updated_at' => now(),
          //]);
        Permission::create([
            'name' => 'Por_Atender Validaciones',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
          ]);
          Permission::create([
            'name' => 'Observados Validaciones',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
          ]);
          Permission::create([
            'name' => 'Atendidos Validaciones',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
          ]);

          Permission::create([
            'name' => 'Buscar Por_Atender',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Listar Por_Atender',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Crear Por_Atender',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Ver Por_Atender',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Editar Por_Atender',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Eliminar Por_Atender',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
          Permission::create([
            'name' => 'Buscar Observados',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Listar Observados',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Crear Observados',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Ver Observados',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Editar Observados',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Eliminar Observados',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
          Permission::create([
            'name' => 'Buscar Atendidos',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Listar Atendidos',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Crear Atendidos',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Ver Atendidos',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Editar Atendidos',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Eliminar Atendidos',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Faltante Validacion_Opciones',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Finalizar Validacion_Opciones',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Crear Validacion_Datos_Personales',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Ver Validacion_Datos_Personales',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Editar Validacion_Datos_Personales',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Eliminar Validacion_Datos_Personales',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Crear Validacion_Documento_Identidad',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Ver Validacion_Documento_Identidad',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Editar Validacion_Documento_Identidad',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Eliminar Validacion_Documento_Identidad',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Crear Validacion_Datos_Ubicacion',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Ver Validacion_Datos_Ubicacion',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Editar Validacion_Datos_Ubicacion',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Eliminar Validacion_Datos_Ubicacion',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Crear Validacion_Idiomas_Discapacidades',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Ver Validacion_Idiomas_Discapacidades',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Editar Validacion_Idiomas_Discapacidades',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Eliminar Validacion_Idiomas_Discapacidades',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Crear Validacion_Estudios_Realizados',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Ver Validacion_Estudios_Realizados',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Editar Validacion_Estudios_Realizados',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Eliminar Validacion_Estudios_Realizados',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Crear Validacion_Datos_Familiares',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Ver Validacion_Datos_Familiares',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Editar Validacion_Datos_Familiares',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Eliminar Validacion_Datos_Familiares',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Crear Validacion_Datos_Vacunaciones',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Ver Validacion_Datos_Vacunaciones',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Editar Validacion_Datos_Vacunaciones',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Eliminar Validacion_Datos_Vacunaciones',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
