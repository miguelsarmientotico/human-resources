#!/bin/bash
php artisan db:seed --class=PermisosEscalafonSeeder
php artisan db:seed --class=PermisosValidacionSeeder
php artisan db:seed --class=PermisosConfiguracionSeeder
php artisan db:seed --class=PermisosReporteSeeder
php artisan db:seed --class=PermisosTrabajadorSeeder
php artisan db:seed --class=PermisosEmisionDocumentoSeeder
