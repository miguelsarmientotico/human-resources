#!/bin/bash
php artisan db:seed --class=DocenteNombradoCategoriaSeeder
php artisan db:seed --class=DocenteNombradoRegimenSeeder
php artisan db:seed --class=DocenteContratadoModalidadSeeder
php artisan db:seed --class=DocenteContratadoClasificacionSeeder
php artisan db:seed --class=DocenteExtraordinarioTiempoSeeder
php artisan db:seed --class=DocenteExtraordinarioModalidadSeeder
php artisan db:seed --class=AdministrativoNombradoIngresoSeeder
php artisan db:seed --class=AdministrativoNombradoNivelRemunerativoSeeder
php artisan db:seed --class=AdministrativoNombradoGrupoOcupacionalSeeder
php artisan db:seed --class=AdministrativoCasIngresoSeeder
php artisan db:seed --class=AdministrativoPlazoFijoIngresoSeeder
php artisan db:seed --class=AdministrativoPlazoFijoNivelRemunerativoSeeder
php artisan db:seed --class=AdministrativoPlazoFijoGrupoOcupacionalSeeder
php artisan db:seed --class=OtroSnpIngresoSeeder
php artisan db:seed --class=OtroJefePracticaTiempoSeeder
