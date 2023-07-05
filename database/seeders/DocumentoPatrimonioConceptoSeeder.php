<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DocumentoPatrimonioConcepto;

class DocumentoPatrimonioConceptoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DocumentoPatrimonioConcepto::create([
            'descripcion' => 'LEY31131',
            'enlace_documento' => 'HTTPS://WWW.MEF.GOB.PE/CONTENIDOS/PRESU_PUBL/CAPACITA/2022/05082022_LEYN31538_MED_MAT_PERS_FINANC_INVERS_AUTORIZ_MODIF_PRESUP.PDF',
            'nivel'=> 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
