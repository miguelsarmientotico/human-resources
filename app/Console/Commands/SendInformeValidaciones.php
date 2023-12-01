<?php

namespace App\Console\Commands;

use Barryvdh\DomPDF\PDF;
use Illuminate\Console\Command;
use App\Models\Validacion;
use App\Jobs\EncolarObservacion;
use App\Jobs\EnviarInformeValidacion;
use Illuminate\Support\Facades\Mail;

class SendInformeValidaciones extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'enviar:informe-validaciones';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'enviar las informe de validaciones';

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
        //$query = Validacion::select('*');
        //$poratender = $query->where('estado_validacion_id', 1)->count();
        //$atendidos = $query->where('estado_validacion_id', 2)->count();
        //$observados = $query->where('estado_validacion_id', 3)->count();
        //$data = [
            //'por_atender' => $poratender,
            //'atendidos' => $atendidos,
            //'observados' => $observados,
        //];
        //$pdf = PDF::loadView('emails.validacion-informe', $data);
        //$pdf = app('dompdf.wrapper')->loadView('emails.validaciones-informe', $data);
        //$validaciones = Validacion::with('persona', 'estado_validacion')->where('estado_validacion_id', 3)->get()->append('observaciones');
        dispatch(new EnviarInformeValidacion('msarmientoti@unsa.edu.pe'));
        return 0;
    }

}
