<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermisosControlSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {           
        //Control Configuración
        Permission::create(['name' => 'Mostrar Configuración_Control', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'Editar Configuración_Control', 'guard_name' => 'sanctum']);
        
        //CRUD Tipos de Papeleta
        Permission::create(['name' => 'Listar Tipos_Papeleta', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'Crear Tipos_Papeleta', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'Mostrar Tipos_Papeleta', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'Editar Tipos_Papeleta', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'Eliminar Tipos_Papeleta', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'Restaurar Tipos_Papeleta', 'guard_name' => 'sanctum']);

        //Cargar Biometrícos
        Permission::create(['name' => 'Listar Cargar_Biométricos', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'Procesar Cargar_Biométricos', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'Importar Cargar_Biométricos', 'guard_name' => 'sanctum']);

        //Registro Biométricos
        Permission::create(['name' => 'Listar Registro_Biométricos', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'Crear Registro_Biométricos', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'Mostrar Registro_Biométricos', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'Editar Registro_Biométricos', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'Eliminar Registro_Biométricos', 'guard_name' => 'sanctum']);

        //CRUD Asistencias
        Permission::create(['name' => 'Listar Asistencias', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'Crear Asistencias', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'Mostrar Asistencias', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'Editar Asistencias', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'Eliminar Asistencias', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'Restaurar Asistencias', 'guard_name' => 'sanctum']);

        //CRUD Vacaciones
        // Permission::create(['name' => 'Programar Vacaciones', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'Solicitudes Vacaciones', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'Crear Vacaciones', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'Mostrar Vacaciones', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'Editar Vacaciones', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'Eliminar Vacaciones', 'guard_name' => 'sanctum']);
        // Permission::create(['name' => 'Revisar Vacaciones', 'guard_name' => 'sanctum']);

        //CRUD Verificaciones
        Permission::create(['name' => 'Listar Verificaciones', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'Crear Verificaciones', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'Mostrar Verificaciones', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'Editar Verificaciones', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'Eliminar Verificaciones', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'Restaurar Verificaciones', 'guard_name' => 'sanctum']);

        //CRUD Papeletas de salida
        Permission::create(['name' => 'Listar Papeleta', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'Crear Papeleta', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'Mostrar Papeleta', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'Editar Papeleta', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'Eliminar Papeleta', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'Autorizar Papeleta', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'Registro Papeleta', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'Retorno Papeleta', 'guard_name' => 'sanctum']);

        //Reporte Papeletas
        Permission::create(['name' => 'Reporte Papeleta', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'Reporte_Directivos Papeleta', 'guard_name' => 'sanctum']);
    }
}
