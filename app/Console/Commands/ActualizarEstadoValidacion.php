<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Validacion;
use App\Models\EstadoValidacion;
use App\Jobs\EncolarObservacion;
use App\Models\EstadoValidacione;
use Illuminate\Support\Facades\Mail;

class ActualizarEstadoValidacion extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'validacion:actualizar_estado';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'insertar estados por defecto';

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
        $validaciones = Validacion::with('persona', 'estado_validaciones')->get()->append('estado_validacion');
        var_dump($validaciones[0]->estado_validacion);
        /*
        foreach ($validaciones as $validacion) {
            if ($validacion->estado_validacion->count() === 0) {
                EstadoValidacione::create([
                    'validacion_id' => $validacion->id
                ]);
            }
        }
        */
        return 0;
    }
}
