<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ConfiguracionControl;

class ConfiguracionControlSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ConfiguracionControl::create([
            'min_entre_marcaciones' => 7
        ]);
        
    }
}
