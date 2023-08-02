<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermisosEmisionDocumentoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //Permission::create([
            //'name' => 'Listar Emision_Documentos',
            //'guard_name' => 'sanctum',
            //'created_at' => now(),
            //'updated_at' => now(),
        //]);
        Permission::create([
            'name' => 'Emision Emision_Documentos',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Permission::create([
            'name' => 'Configuracion Emision_Documentos',
            'guard_name' => 'sanctum',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
