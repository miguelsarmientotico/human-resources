<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Validacion;
use App\Jobs\EncolarObservacion;
use Illuminate\Support\Facades\Mail;

class SendObservaciones extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'enviar:observaciones';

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
        $validaciones = Validacion::with('persona')->where('id', 85)->get()->append('observaciones');
        foreach ($validaciones as $validacion) {
            //var_dump($validacion->persona->correo_institucional);
            //var_dump($validacion->observaciones);
            dispatch(new EncolarObservacion($validacion->persona->correo_institucional, $validacion->observaciones));
        }
        return 0;
    }
}
