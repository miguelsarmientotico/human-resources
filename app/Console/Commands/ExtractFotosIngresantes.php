<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Inscripcion;
use App\Models\Document;
use App\Models\Archivo;
use Illuminate\Support\Facades\Storage;

class ExtractFotosIngresantes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'extract:fotos-ingresantes';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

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
        $ingresantes = \DB::table('inscripciones as i')
            ->join('documents as d', 'd.inscripcion_id', '=', 'i.id')
            ->join('archivos as a', 'a.id', '=', 'd.archivo_id')
            ->select('i.id', 'd.docname', 'a.path')
            ->where('i.proceso_fase_id', 90)
            ->where('i.estado', '7')
            ->where('d.tipodoc_id', 1)
            ->get();

        foreach($ingresantes as $i)
        {
            echo "copiando ".$i->path."\n";
            $parts = explode('/', $i->path);
            $filename = end($parts);
            Storage::copy($i->path, 'fotos-ingresantes/'.$filename);
        }
        
        return 0;
    }
}
