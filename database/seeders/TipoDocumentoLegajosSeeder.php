<?php

namespace Database\Seeders;
use App\Models\TipoDocumentoLegajo;
use Illuminate\Database\Seeder;

class TipoDocumentoLegajosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        TipoDocumentoLegajo::create([
            'nombre' => 'DOCUMENTO IDENTIDAD',
            'descripcion' => 'DOCUMENTO IDENTIDAD',
            'extension' => 'pdf',
            'mime' => 'application/pdf',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        TipoDocumentoLegajo::create([
            'nombre' => 'IDIOMA',
            'descripcion' => 'IDIOMA',
            'extension' => 'pdf',
            'mime' => 'application/pdf',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        TipoDocumentoLegajo::create([
            'nombre' => 'DISCAPACIDAD',
            'descripcion' => 'DISCAPACIDAD',
            'extension' => 'pdf',
            'mime' => 'application/pdf',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        TipoDocumentoLegajo::create([
            'nombre' => 'ESTUDIOS',
            'descripcion' => 'ESTUDIOS',
            'extension' => 'pdf',
            'mime' => 'application/pdf',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        TipoDocumentoLegajo::create([
            'nombre' => 'PASAPORTE',
            'descripcion' => 'PASAPORTE',
            'extension' => 'pdf',
            'mime' => 'application/pdf',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
