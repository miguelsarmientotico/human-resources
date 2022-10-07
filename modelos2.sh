#!/bin/bash
#php artisan make:model TipoEvento -mfsc
#php artisan make:model Evento -mfsc
#php artisan make:model TipoTrabajadore -mfsc
#php artisan make:model CondicionTrabajadore -mfsc
#php artisan make:model CategoriaTrabajadore -mfsc
#php artisan make:migration add_tipo_categoria_condicion_dependencia_ubicacion_to_rol_informacion_documento_legajos_table
#php artisan make:migration remove_ubicacion_categoria_cargo_to_informacion_roles_table

#php artisan make:model Validacione -mfsc
#php artisan make:model TempDatoPersonale -mfsc
#php artisan make:model EstadoValidacione -mfsc
#php artisan make:model TipoValidacione -mfsc
#php artisan make:model TempDocumentoIdentidade -mfsc
#php artisan make:model TempDatoUbicacione -mfsc
#php artisan make:model TempIdioma -mfsc
#php artisan make:model TempDiscapacidade -mfsc
#php artisan make:model TempEstudioRealizado -mfsc
#php artisan make:model TempDatoFamiliare -mfsc
#php artisan make:model TempDatoVacunacione -mfsc
#php artisan make:model TempDatoMedico -mfsc
#php artisan make:model TempPersona -mfsc
#php artisan make:model TempInfoMedico -mfsc
#php artisan make:model TempInfoIdioma -mfsc
#php artisan make:model TempDocumentoIdentidade -mfsc
#php artisan make:model TempInfoDireccione -mfsc
#php artisan make:model TempPersonaFamiliare -mfsc
#php artisan make:model TempInfoFamiliare -mfsc
#php artisan make:model TempInfoDiscapacidade -mfsc
#php artisan make:model TempInfoVacuna -mfsc
#php artisan make:model TempInfoEstudio -mfsc
php artisan make:migration update_info_validacion_observacion_estado_to_temp_personas_table
php artisan make:migration update_info_validacion_observacion_estado_to_temp_info_medicos_table
php artisan make:migration update_info_validacion_observacion_estado_to_temp_info_idiomas_table
php artisan make:migration update_info_validacion_observacion_estado_to_temp_documento_identidades_table
php artisan make:migration update_info_validacion_observacion_estado_to_temp_info_direcciones_table
php artisan make:migration update_info_validacion_observacion_estado_to_temp_persona_familiares_table
php artisan make:migration update_info_validacion_observacion_estado_to_temp_familiares_table
php artisan make:migration update_info_validacion_observacion_estado_to_temp_info_discapacidades_table
php artisan make:migration update_info_validacion_observacion_estado_to_temp_info_vacunas_table
php artisan make:migration update_info_validacion_observacion_estado_to_temp_info_estudios_table
php artisan make:migration update_info_validacion_observacion_estado_to_temp_info_numeros_table


/*
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "rol_informacion_documento_legajos",
      "statement" => "insert",
      "element" => $rol_informacion_documento_legajo,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    */