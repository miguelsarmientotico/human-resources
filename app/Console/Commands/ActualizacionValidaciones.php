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

class ActualizacionValidaciones extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'actualizacion:validaciones';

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
        $personas = Persona::with('validaciones')->get()->append('validacion_datos_personales', 'validacion_cv');
        foreach($personas as $persona){
            if($persona->validacion_datos_personales === null){
                Validacion::create([
                    "persona_id"=> $persona->id,
                    "formulario_validacion_tipo_id" => 1,
                ]);
            }
            if($persona->validacion_cv === null){
                Validacion::create([
                    "persona_id"=> $persona->id,
                    "formulario_validacion_tipo_id" => 2,
                ]);
            }
        }
        return 0;
    }
}
