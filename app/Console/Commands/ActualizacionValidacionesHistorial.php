<?php

namespace App\Console\Commands;

use App\Http\Controllers\ValidacionController;
use Illuminate\Console\Command;
use App\Models\Validacion;
use App\Models\EstadoValidacion;
use App\Jobs\EncolarObservacion;
use App\Models\EstadoValidacione;
use App\Models\Persona;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ActualizacionValidacionesHistorial extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'actualizacion:validacioneshistorial';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'actualizar validaciones';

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
        $validaciones = Validacion::get()->append('estado_validacion');
        foreach ($validaciones as $validacion) {
            //var_dump($validacion->estado_validacion);
            if ($validacion->estado_validacion === null) {
                EstadoValidacione::create([
                    'validacion_id' => $validacion->id,
                    'tipo_estado' => 'NUEVO',
                ]);
            }
        }

        return 0;
    }
}
