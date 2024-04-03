<?php

namespace App\Console\Commands;

use App\Http\Controllers\ValidacionController;
use Illuminate\Console\Command;
use App\Models\Validacion;
use App\Models\EstadoValidacion;
use App\Jobs\EncolarObservacion;
use App\Models\EstadoValidacione;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class Test extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:test';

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
        $validaciones = Validacion::with('persona')->get()->append('estado_validacion');
        $validacionController = new ValidacionController();

        $request = new Request();
        $request->merge([
            'estado_validacion' => 'PRIMERA ATENCION',
        ]);

        $validacionController->paginateValidacion($request);

        return 0;
    }
}
