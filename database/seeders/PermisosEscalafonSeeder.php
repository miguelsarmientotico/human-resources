<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermisosEscalafonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //Permission::create([
            //'name' => 'Listar Escalafon',
            //'guard_name' => 'sanctum',
            //'created_at' => now(),
            //'updated_at' => now(),
        //]);
        Permission::create([
            'name' => 'Legajos Escalafon',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Busqueda_Personas Escalafon',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Listar Legajo',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Crear Legajo',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Ver Legajo',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Ver_Ficha Legajo',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Descargar Legajo',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Ver_Puesto_Laboral Legajo',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Buscar Legajo',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Datos_Personales_Documento_Identidad Datos',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Datos_Ubicacion Datos',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Idiomas_Discapacidad Datos',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Estudios_Realizados Datos',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Datos_Familiares Datos',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Datos_Vacunacion Datos',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Crear_Datos_Personales Datos_Personales_Documento_Identidad',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Editar_Datos_Personales Datos_Personales_Documento_Identidad',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Crear_Documento_Identidad Datos_Personales_Documento_Identidad',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Crear Datos_Ubicaciones',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Editar Datos_Ubicaciones',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Crear_Idiomas Idiomas/Discapacidades',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Editar_Idiomas Idiomas/Discapacidades',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Crear_Discapacidades Idiomas/Discapacidades',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Editar_Discapacidades Idiomas/Discapacidades',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Crear Estudios_Realizados',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Editar Estudios_Realizados',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Crear Datos_Familiares',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Editar Datos_Familiares',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Crear Datos_Vacunacion',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Editar Datos_Vacunacion',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Buscar Puesto_Laboral',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Crear Puesto_Laboral',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Editar Puesto_Laboral',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Historial_Eventos Puesto_Laboral',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Eliminar Puesto_Laboral',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Ver Puesto_Laboral',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Eventos_Puesto_Laboral Puesto_Laboral',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Buscar Informacion',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Crear Informacion',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Ver Informacion',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Editar Informacion',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Eliminar Informacion',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Activar Informacion',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Buscar Evento_Laboral',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Crear Evento_Laboral',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Ver Evento_Laboral',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Editar Evento_Laboral',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Eliminar Evento_Laboral',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Buscar Ingresos',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Crear Ingresos',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Ver Ingresos',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Editar Ingresos',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Eliminar Ingresos',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Buscar Planilla',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Crear Planilla',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Ver Planilla',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Editar Planilla',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Eliminar Planilla',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Buscar Busqueda_Personas',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Listar Busqueda_Personas',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Crear Busqueda_Personas',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Ver Busqueda_Personas',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Editar Busqueda_Personas',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Eliminar Busqueda_Personas',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
