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
            'name' => 'Jean Vargas',
            'email' => 'jvargasbe@unsa.edu.pe',
            'password' => '123',
            'google_id' => '100211937847026377972',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        User::create([
            'name' => 'Luis Piccone Diaz',
            'email' => 'lpiccone@unsa.edu.pe',
            'password' => '12345678',
            'google_id' => '107000254420915502693',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        User::create([
            'name' => 'Miguel Sarmiento',
            'email' => 'msarmientoti@unsa.edu.pe',
            'password' => '1234',
            'google_id' => '109177040780124905397',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        User::create([
            'name' => 'Robert Arce Apaza',
            'email' => 'rarcea@unsa.edu.pe',
            'password' => '111',
            'google_id' => '114812855776111313122',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        User::create([
            'name' => 'Samuel Quecara Apaza',
            'email' => 'squecaraa@unsa.edu.pe',
            'password' => '111',
            'google_id' => '114812855776111313122',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        User::create([
            'name' => 'Christian Valdivia Baldarrago',
            'email' => 'cvaldivia@unsa.edu.pe',
            'password' => '111',
            'google_id' => '114812855776111313122',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // User::create([
        //     'name' => 'Administrador de Sistema',
        //     'email' => 'sisinscripcionadm@unsa.edu.pe',
        //     'password' => '1234',
        //     'google_id' => '102706962031638550009',
        //     'created_at' => now(),
        //     'updated_at' => now(),
        // ]);
        // Operador::create([
        //     'id' => 1,
        //     'is_admin' => true,
        //     'supervisor_id' => null,
        //     'created_at' => now(),
        //     'updated_at' => now(),
        // ]);

        // Operador::create([
        //     'id' => 2,
        //     'is_admin' => true,
        //     'supervisor_id' => null,
        //     'created_at' => now(),
        //     'updated_at' => now(),
        // ]);

        $jean = User::find(1);
        $jean->assignRole('Superadmin');
        $jean->assignRole('Escalafon');
        $jean->assignRole('Trabajador');
        $jean->assignRole('Visitante');
        $jean->assignRole('Control');

        $luis = User::find(2);
        $luis->assignRole('Superadmin');
        $luis->assignRole('Escalafon');
        $luis->assignRole('Trabajador');
        $luis->assignRole('Visitante');
        $luis->assignRole('Control');
        
        $miguel = User::find(3);
        $miguel->assignRole('Superadmin');
        $miguel->assignRole('Escalafon');
        $miguel->assignRole('Trabajador');
        $miguel->assignRole('Visitante');
        $miguel->assignRole('Control');

        $robert = User::find(4);
        $robert->assignRole('Superadmin');
        $robert->assignRole('Escalafon');
        $robert->assignRole('Trabajador');
        $robert->assignRole('Visitante');
        $robert->assignRole('Control');

        $samuel = User::find(5);
        $samuel->assignRole('Superadmin');
        $samuel->assignRole('Escalafon');
        $samuel->assignRole('Trabajador');
        $samuel->assignRole('Visitante');
        $samuel->assignRole('Control');

        $christian = User::find(6);
        $christian->assignRole('Superadmin');
        $christian->assignRole('Escalafon');
        $christian->assignRole('Trabajador');
        $christian->assignRole('Visitante');
        $christian->assignRole('Control');
     
    }
}
