#!/bin/bash
php artisan make:model TipoEvento -mfsc
php artisan make:model Evento -mfsc
php artisan make:model TipoTrabajadore -mfsc
php artisan make:model CondicionTrabajadore -mfsc
php artisan make:model CategoriaTrabajadore -mfsc
php artisan make:migration add_tipo_categoria_condicion_dependencia_ubicacion_to_rol_informacion_documento_legajos_table
php artisan make:migration remove_ubicacion_categoria_cargo_to_informacion_roles_table

