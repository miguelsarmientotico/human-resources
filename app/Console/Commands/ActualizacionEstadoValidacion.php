<?php

namespace App\Console\Commands;

use App\Http\Controllers\EstadoValidacioneController;
use App\Http\Controllers\ValidacionController;
use Illuminate\Console\Command;
use App\Models\Validacion;
use App\Models\EstadoValidacion;
use App\Jobs\EncolarObservacion;
use App\Models\EstadoValidacione;
use App\Models\InfoValidacion;
use App\Models\Persona;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ActualizacionEstadoValidacion extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'actualizacion:estadovalidacion';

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
        $validaciones = Validacion::where('formulario_validacion_tipo_id', 1)->get();
        $estadoValidacionController =  new EstadoValidacioneController();
        foreach ($validaciones as $validacion) {
            $info_validaciones = InfoValidacion::where('validacion_id', $validacion->id)
                ->with('tipo_validacion')
                ->get();
            $existe = false;
            foreach ($info_validaciones as $info_validacion) {
                if ($info_validacion->observacion !== null) {
                    $existe = $existe | true;
                }
            }
            if ($existe && $validacion->tipo_estado === 'NUEVO') {
                EstadoValidacione::create([
                    'validacion_id' => $validacion->id,
                    'tipo_estado' => 'PRIMERA ATENCION',
                ]);
            }
        }

        return 0;
    }
}
