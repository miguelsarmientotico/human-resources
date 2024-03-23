<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Validacion;
use App\Jobs\EncolarObservacion;
use App\Models\InfoValidacion;
use App\Models\TipoValidacion;
use Illuminate\Support\Facades\Mail;

class ActualizacionInfoValidacionToValidacionToTipoValidacion extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'actualizacion-info-validaciones:actualizar';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '
    actualizacion de validaciones y tipo validaciones,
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
        $validaciones = Validacion::select('*');
        //$validaciones = $validaciones->where('persona_id', 3253);
        $validaciones_datos_personales = $validaciones
            ->where('formulario_validacion_tipo_id', 1)
            ->get();
        foreach ($validaciones_datos_personales as $validacion) {
            $this->actualizarInfoValidacionesDatosPersonales($validacion);
        }

        $validaciones = Validacion::select('*');
        $validaciones_cv = $validaciones
            ->where('formulario_validacion_tipo_id', 2)
            ->get();
        foreach ($validaciones_cv as $validacion) {
            $this->actualizarInfoValidacionesCV($validacion);
        }
        return 0;
    }
    public function actualizarInfoValidacionesDatosPersonales(Validacion $validacion)
    {
        $info_validaciones = InfoValidacion::where('validacion_id', $validacion->id)
            ->with('tipo_validacion')
            ->get();
        $tipos_validaciones = [
            'datos_personales',
            'documentos_identidad',
            'datos_ubicacion',
            'idiomas_discapacidades',
            'estudios_realizados',
            'datos_familiares',
            'datos_vacunaciones',
            'estudios_academicos',
            'anexos',
            'capacitaciones',
        ];
        foreach ($tipos_validaciones as $tipo_validacion) {
            $existe = false;
            foreach ($info_validaciones as $info_validacion) {
                if ($info_validacion->tipo_validacion->nombre === $tipo_validacion) {
                    $existe = true;
                }
            }
            if ($existe === false) {
                $tipo_validacion_actual = TipoValidacion::where('nombre', $tipo_validacion)->first();
                InfoValidacion::create([
                    'tipo_validacion_id' => $tipo_validacion_actual->id,
                    'validacion_id' => $validacion->id,
                ]);
            }
        }
    }
    public function actualizarInfoValidacionesCV(Validacion $validacion)
    {
        $info_validaciones = InfoValidacion::where('validacion_id', $validacion->id)
            ->with('tipo_validacion')
            ->get();
        $tipos_validaciones = [
            'experiencia_docente',
            'experiencia_cargos',
            'registro_profesional',
            'reconocimiento_honores',
            'actividad_investigacion',
            'publicaciones',
            'movilidad_academica',
            'experiencia_externa',
            'membresias',
        ];
        foreach ($tipos_validaciones as $tipo_validacion) {
            $existe = false;
            foreach ($info_validaciones as $info_validacion) {
                if ($info_validacion->tipo_validacion->nombre === $tipo_validacion) {
                    $existe = true;
                }
            }
            if ($existe === false) {
                $tipo_validacion_actual = TipoValidacion::where('nombre', $tipo_validacion)->first();
                InfoValidacion::create([
                    'tipo_validacion_id' => $tipo_validacion_actual->id,
                    'validacion_id' => $validacion->id,
                ]);
            }
        }
    }
}
