<?php

namespace Database\Seeders;

use App\Models\ConceptoMonto;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();
        $this->call(RoleSeeder::class);
        $this->call(UserSeeder::class);
        // $this->call(ConceptoMontosSeeder::class);
//:::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::
        $this->call(TipoCategoriaSeeder::class);
        $this->call(TipoDiscapacidadesSeeder::class);
        $this->call(TipoDocumentoLegajosSeeder::class);
        $this->call(TipoDocumentosSeeder::class);
        $this->call(TipoFamiliaresSeeder::class);
        $this->call(TipoInstitucionesSeeder::class);
        $this->call(TipoPeriodosSeeder::class);
        $this->call(TipoReconocimientosSeeder::class);
    }
}
