<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Validacion;
use App\Jobs\EncolarObservacion;
use Illuminate\Support\Facades\Mail;

class Actualizacion11mar2024 extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'actualizacion:11marzo2024';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '
    creacion de formulario tipo validaciones,
    asignacion por defecto de todos a DATOS PERSONALES, 
    ';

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
        $validaciones = Validacion::with('persona', 'estado_validacion')->where('estado_validacion_id', 3)->get()->append('observaciones');
        foreach ($validaciones as $validacion) {
            dispatch(new EncolarObservacion($validacion->persona->correo_institucional, $validacion->observaciones));
        }
        return 0;
    }

}
