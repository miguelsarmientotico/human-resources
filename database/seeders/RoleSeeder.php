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
        $trabajador = Role::create([
            'name' => 'Trabajador',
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
        $visitante = Role::create([
            'name' => 'Visitante',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        $control = Role::create([
            'name' => 'Control',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);


    
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

Permission::create(['name' => 'Listar Inicio', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Listar Administracion', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Listar Escalafon', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Listar Configuracion', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Listar InformacionComplementaria', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Programar Vacaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Revisar Vacaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Listar Trabajador', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Listar Reportes', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Registro PapeletasSalida', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Asistencia Vacaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Listar Justificaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Justificaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Mostrar Justificaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Justificaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Justificaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Restaurar Justificaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Mostrar ConfiguraciÃ³n_Control', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar ConfiguraciÃ³n_Control', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Listar Tipos_Papeleta', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Tipos_Papeleta', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Mostrar Tipos_Papeleta', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Tipos_Papeleta', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Tipos_Papeleta', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Restaurar Tipos_Papeleta', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Listar Cargar_BiomÃ©tricos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Procesar Cargar_BiomÃ©tricos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Importar Cargar_BiomÃ©tricos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Listar Registro_BiomÃ©tricos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Registro_BiomÃ©tricos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Mostrar Registro_BiomÃ©tricos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Registro_BiomÃ©tricos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Registro_BiomÃ©tricos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Listar Asistencias', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Asistencias', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Mostrar Asistencias', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Asistencias', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Asistencias', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Restaurar Asistencias', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Solicitudes Vacaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Vacaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Mostrar Vacaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Vacaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Vacaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Listar Verificaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Verificaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Mostrar Verificaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Verificaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Verificaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Restaurar Verificaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Listar Papeleta', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Papeleta', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Mostrar Papeleta', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Papeleta', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Papeleta', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Autorizar Papeleta', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Registro Papeleta', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Retorno Papeleta', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Legajos Escalafon', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Busqueda_Personas Escalafon', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Listar Legajo', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Legajo', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ver Legajo', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ver_Ficha Legajo', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Descargar Legajo', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ver_Puesto_Laboral Legajo', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Buscar Legajo', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Datos_Personales_Documento_Identidad Datos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Datos_Ubicacion Datos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Idiomas_Discapacidad Datos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Estudios_Realizados Datos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Datos_Familiares Datos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Datos_Vacunacion Datos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear_Datos_Personales Datos_Personales_Documento_Identidad', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar_Datos_Personales Datos_Personales_Documento_Identidad', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear_Documento_Identidad Datos_Personales_Documento_Identidad', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Datos_Ubicaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Datos_Ubicaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear_Idiomas Idiomas/Discapacidades', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar_Idiomas Idiomas/Discapacidades', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear_Discapacidades Idiomas/Discapacidades', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar_Discapacidades Idiomas/Discapacidades', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Estudios_Realizados', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Estudios_Realizados', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Datos_Familiares', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Datos_Familiares', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Datos_Vacunacion', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Datos_Vacunacion', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Buscar Puesto_Laboral', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Puesto_Laboral', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Puesto_Laboral', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Historial_Eventos Puesto_Laboral', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Puesto_Laboral', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ver Puesto_Laboral', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eventos_Puesto_Laboral Puesto_Laboral', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Buscar Informacion', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Informacion', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ver Informacion', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Informacion', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Informacion', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Activar Informacion', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Buscar Evento_Laboral', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Evento_Laboral', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ver Evento_Laboral', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Evento_Laboral', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Evento_Laboral', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Buscar Ingresos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Ingresos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ver Ingresos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Ingresos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Ingresos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Buscar Planilla', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Planilla', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ver Planilla', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Planilla', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Planilla', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Buscar Busqueda_Personas', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Listar Busqueda_Personas', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Busqueda_Personas', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ver Busqueda_Personas', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Busqueda_Personas', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Busqueda_Personas', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Por_Atender Validaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Observados Validaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Atendidos Validaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Buscar Por_Atender', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Listar Por_Atender', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Por_Atender', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ver Por_Atender', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Por_Atender', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Por_Atender', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Buscar Observados', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Listar Observados', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Observados', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ver Observados', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Observados', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Observados', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Buscar Atendidos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Listar Atendidos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Atendidos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ver Atendidos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Atendidos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Atendidos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Faltante Validacion_Opciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Finalizar Validacion_Opciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Validacion_Datos_Personales', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ver Validacion_Datos_Personales', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Validacion_Datos_Personales', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Validacion_Datos_Personales', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Validacion_Documento_Identidad', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ver Validacion_Documento_Identidad', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Validacion_Documento_Identidad', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Validacion_Documento_Identidad', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Validacion_Datos_Ubicacion', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ver Validacion_Datos_Ubicacion', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Validacion_Datos_Ubicacion', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Validacion_Datos_Ubicacion', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Validacion_Idiomas_Discapacidades', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ver Validacion_Idiomas_Discapacidades', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Validacion_Idiomas_Discapacidades', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Validacion_Idiomas_Discapacidades', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Validacion_Estudios_Realizados', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ver Validacion_Estudios_Realizados', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Validacion_Estudios_Realizados', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Validacion_Estudios_Realizados', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Validacion_Datos_Familiares', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ver Validacion_Datos_Familiares', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Validacion_Datos_Familiares', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Validacion_Datos_Familiares', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Validacion_Datos_Vacunaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ver Validacion_Datos_Vacunaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Validacion_Datos_Vacunaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Validacion_Datos_Vacunaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Tipo_Grados Configuracion', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Tipo_Idiomas Configuracion', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Tipo_Discapacidades Configuracion', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Tipo_Documento_Legajos Configuracion', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Tipo_Documento_Identidades Configuracion', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Tipo_Familiares Configuracion', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Tipo_Reconocimientos Configuracion', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Tipo_Evento_Laborales Configuracion', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Tipo_Categorias Configuracion', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Tipo_Trabajador Configuracion', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Condicion_Trabajador Configuracion', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Categoria_Trabajador Configuracion', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ley_Ingresos Configuracion', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Tipo_Ingresos Configuracion', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Dependencias Configuracion', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ubicaciones Configuracion', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ubigeos Configuracion', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Tipo_Instituciones Configuracion', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Instituciones Configuracion', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Tipo_Validaciones Configuracion', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Buscar Tipo_Grados', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Listar Tipo_Grados', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Tipo_Grados', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ver Tipo_Grados', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Tipo_Grados', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Tipo_Grados', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Buscar Tipo_Idiomas', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Listar Tipo_Idiomas', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Tipo_Idiomas', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ver Tipo_Idiomas', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Tipo_Idiomas', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Tipo_Idiomas', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Buscar Tipo_Discapacidades', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Listar Tipo_Discapacidades', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Tipo_Discapacidades', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ver Tipo_Discapacidades', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Tipo_Discapacidades', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Tipo_Discapacidades', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Buscar Tipo_Documento_Legajos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Listar Tipo_Documento_Legajos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Tipo_Documento_Legajos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ver Tipo_Documento_Legajos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Tipo_Documento_Legajos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Tipo_Documento_Legajos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Buscar Tipo_Documento_Identidades', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Listar Tipo_Documento_Identidades', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Tipo_Documento_Identidades', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ver Tipo_Documento_Identidades', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Tipo_Documento_Identidades', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Tipo_Documento_Identidades', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Buscar Tipo_Familiares', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Listar Tipo_Familiares', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Tipo_Familiares', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ver Tipo_Familiares', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Tipo_Familiares', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Tipo_Familiares', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Buscar Tipo_Reconocimientos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Listar Tipo_Reconocimientos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Tipo_Reconocimientos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ver Tipo_Reconocimientos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Tipo_Reconocimientos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Tipo_Reconocimientos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Buscar Tipo_Evento_Laborales', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Listar Tipo_Evento_Laborales', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Tipo_Evento_Laborales', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ver Tipo_Evento_Laborales', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Tipo_Evento_Laborales', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Tipo_Evento_Laborales', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Buscar Tipo_Categorias', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Listar Tipo_Categorias', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Tipo_Categorias', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ver Tipo_Categorias', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Tipo_Categorias', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Tipo_Categorias', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Buscar Tipo_Trabajador', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Listar Tipo_Trabajador', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Tipo_Trabajador', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ver Tipo_Trabajador', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Tipo_Trabajador', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Tipo_Trabajador', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Buscar Condicion_Trabajador', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Listar Condicion_Trabajador', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Condicion_Trabajador', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ver Condicion_Trabajador', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Condicion_Trabajador', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Condicion_Trabajador', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Buscar Categoria_Trabajador', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Listar Categoria_Trabajador', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Categoria_Trabajador', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ver Categoria_Trabajador', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Categoria_Trabajador', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Categoria_Trabajador', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Buscar Ley_Ingresos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Listar Ley_Ingresos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Ley_Ingresos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ver Ley_Ingresos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Ley_Ingresos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Ley_Ingresos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Buscar Tipo_Ingresos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Listar Tipo_Ingresos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Tipo_Ingresos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ver Tipo_Ingresos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Tipo_Ingresos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Tipo_Ingresos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Buscar Dependencias', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Listar Dependencias', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Dependencias', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ver Dependencias', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Dependencias', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Dependencias', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Buscar Ubicaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Listar Ubicaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Ubicaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ver Ubicaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Ubicaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Ubicaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Buscar Ubigeos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Listar Ubigeos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Ubigeos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ver Ubigeos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Ubigeos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Ubigeos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Buscar Tipo_Instituciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Listar Tipo_Instituciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Tipo_Instituciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ver Tipo_Instituciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Tipo_Instituciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Tipo_Instituciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Buscar Instituciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Listar Instituciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Instituciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ver Instituciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Instituciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Instituciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Buscar Tipo_Validaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Listar Tipo_Validaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Tipo_Validaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Ver Tipo_Validaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Tipo_Validaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Eliminar Tipo_Validaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Reporte Reporte', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Listar Reporte_General', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Seleccionar_Categoria Reporte_General', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Descargar_Reporte Reporte_General', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Descargar Reporte_General', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Buscar Reporte_General', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Datos_Personales Trabajador', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear_Datos_Personales Trabajador_Datos_Personales_Documento_Identidad', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar_Datos_Personales Trabajador_Datos_Personales_Documento_Identidad', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear_Documento_Identidad Trabajador_Datos_Personales_Documento_Identidad', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Trabajador_Datos_Ubicaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Trabajador_Datos_Ubicaciones', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear_Idiomas Trabajador_Idiomas/Discapacidades', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar_Idiomas Trabajador_Idiomas/Discapacidades', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear_Discapacidades Trabajador_Idiomas/Discapacidades', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar_Discapacidades Trabajador_Idiomas/Discapacidades', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Trabajador_Estudios_Realizados', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Trabajador_Estudios_Realizados', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Trabajador_Datos_Familiares', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Trabajador_Datos_Familiares', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Crear Trabajador_Datos_Vacunacion', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Editar Trabajador_Datos_Vacunacion', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Emision Emision_Documentos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);
Permission::create(['name' => 'Configuracion Emision_Documentos', 'guard_name' => 'sanctum'])->syncRoles([$superadmin, $superadmin]);

        

    }
}
