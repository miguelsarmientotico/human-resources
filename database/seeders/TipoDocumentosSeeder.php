<?php

namespace Database\Seeders;
use App\Models\TipoDocumento;
use Illuminate\Database\Seeder;

class TipoDocumentosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        TipoDocumento::create([
            'descripcion' => 'DNI',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        TipoDocumento::create([
            'descripcion' => 'PASAPORTE',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        TipoDocumento::create([
            'descripcion' => 'CARNET EXTRANJERIA',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        TipoDocumento::create([
            'descripcion' => 'LIBRETA MILITAR',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        TipoDocumento::create([
            'descripcion' => 'LICENCIA CONDUCIR',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        TipoDocumento::create([
            'descripcion' => 'REG. UNICO DE CONTRIBUYENTES',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
