<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use App\Models\Archivo;

class RemoveUnlinkedFiles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'remove:unlinked';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Remueve archivos que fueron subidos pero que no fueron usados';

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
        $archivos = Archivo::where('unlinked', true)->get();
        echo "Se removera ".count($archivos)." archivos sin usar.\n";

        try {
            foreach($archivos as $a)
            {
                echo "------------------------------------------------\n";
                echo "Ahora eliminando ".$a->path."\n";
                Storage::delete($a->path);
                $a->delete();

                $directory = preg_split('~\/(?=[^\/]*$)~', $a->path);
                $directory = $directory[0];
                $files = Storage::allFiles($directory);
                echo "Se encontro ".count($files)." archivo en directorio ".$directory."\n";
                
                if(count($files) == 0){
                    echo "Eliminando directorio tambien...\n";
                    Storage::deleteDirectory($directory);
                }
            }
        } catch(\Exception $e){
            echo "Una excepcion ha ocurrido ".$e;
            return 1;
        }

        return 0;
    }
}
