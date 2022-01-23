<?php

namespace Database\Seeders;

use App\Models\Operador;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::create([
            'firstname' => 'SISTEMA',
            'fathername' => 'ADMISION',
            'mothername' => 'INSCRIPCIONES',
            'google_id' => '112916808380545814827',
            'email' => 'sisinscripcionadm@unsa.edu.pe',
            'docu_tipo_id' => 1,
            'ndoc' => '12345678',
            'email_verified_at' => '2021-09-06 16:01:16',
            'password' => bcrypt('12345678'),
            'updated_at' => now(),
            'two_factor_secret' => now(),
            'two_factor_recovery_codes' => now(),

        ]);

        User::create([
            'firstname' => 'JESUS',
            'fathername' => 'ORTIZ',
            'mothername' => 'CHAVEZ',
            'google_id' => '112916808380545814827',
            'email' => 'jortiz@unsa.edu.pe',
            'docu_tipo_id' => 1,
            'ndoc' => '88888888',
            'email_verified_at' => '2021-09-06 16:01:16',
            'password' => bcrypt('12345678'),
            'updated_at' => now(),
            'two_factor_secret' => now(),
            'two_factor_recovery_codes' => now(),

        ]);

        Operador::create([
            'id' => 1,
            'is_admin' => true,
            'supervisor_id' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Operador::create([
            'id' => 2,
            'is_admin' => true,
            'supervisor_id' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $user = User::find(1);
        $user->assignRole('Superadmin');
        //$user->assignRole('Administrador');
        //$user->assignRole('Supervisor');
        //$user->assignRole('Operador');

        $jesus = User::find(2);
        $jesus->assignRole('Operador');
    }
}
