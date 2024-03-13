<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Validacion;
use App\Jobs\EncolarObservacion;
use App\Models\Persona;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use PhpParser\Node\Stmt\TryCatch;

class EliminarUsuarioPorDNI extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:DeleteForDNI {dni}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'enviar las observaciones cada 5 minutos';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $dni = $this->argument('dni');
        $personas = Persona::select('*')->with('documento_identidades', 'user')->get()->append('dni');
        $persona = null;
        $persona = $personas->first(function ($p) use ($dni) {
            try {
                return $p->dni == $dni;
            } catch (\Throwable $th) {
                return false;
            }
        });
        if ($persona) {
            if ($persona->user) {
                $user = User::where('id', $persona->user->id)->first();
                $persona = Persona::where('id', $persona->id)->first();
                $persona->delete();
                $user->delete();
                var_dump('eliminado con exito');
            } else {
                $persona = Persona::where('id', $persona->id)->first();
                $persona->delete();
                var_dump('la persona no tiene user, eliminado solo persona');
            }
        } else {
            var_dump($dni);
            var_dump('no se encontro al usuario');
        }

        //$user = $persona->user;
        //return 0;
    }
}
