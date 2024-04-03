<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Persona;
use App\Models\DocumentoIdentidad;

class ActualizarDni  extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'actualizar:datos';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'actualizar datos con api de ouis';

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
       
        $temporal_personas = Persona::all();
        $temporal_documentos = DocumentoIdentidad::all();
        foreach ($temporal_documentos as $documento) {
            \Log::info("Ingrese");
            try {
                $users = Http::get('https://my.apidev.pro/api/dni/'.$documento->numero_documento.'?api_token=cead8aaca89d237f5f2c0dc3c844b0df13182451e15fbb2f1183fcc79069290f');
                if($users['success']){
                        $temporal_persona = Persona::select('personas.*')
                        ->join("documento_identidades","personas.id","documento_identidades.persona_id") 
                        ->where('documento_identidades.numero_documento','=',$documento->numero_documento)
                        ->first();
                        \Log::info("ANTES : ".$temporal_persona);
                        $temporal_persona->sexo = ($users['data']['sexo']=='MASCULINO')?'Masculino':'Femenino';
                        $temporal_persona->fecha_nacimiento = $users['data']['fecha_nacimiento'];
                        $temporal_persona->estado_civil = $users['data']['estado_civil']=='CASADO'?'Casado':'Soltero';
                        \Log::info("DESPUES : ".$temporal_persona);
                        $temporal_persona->update();
                       
                }else{
                    \Log::info("No encontrado::::: " . $users); // Convertir la respuesta a JSON antes de registrar en el log
                }
               
            } catch (\Exception $e) {
                // Manejar excepciones si es necesario
            }
        }
        return 0;
    }
}
