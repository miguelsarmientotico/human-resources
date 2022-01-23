<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Especialidad;
use App\Models\AdmisionEscuela;
use App\Models\AlumnoEscuela;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class EspecialidadController extends Controller
{
    public function especialidades($nues)
    {
        //$especialidades = Especialidad::where('nues', $nues)->whereRaw('plan = (select max(plan) from actespe where nues = ?)', [$nues])->orderBy('nomesp')->get();
        /*try {
            $especialidades = Especialidad::all();
            //code...
        } catch (\Throwable $th) {
            \Log::error( $th);
        }        
        return $especialidades;*/

        //ARTES, EDUCACIÓN, CIENCIAS DE LA COMUNICACIÓN y GESTIÓN
        //$escuelas_especialidades_habilitadas_2022 = ['471', '461', '478', '489'];

        $especialidades = [];
        $escuela = AdmisionEscuela::where('nues', $nues)->where('estado_especialidad', true)->where('estado', true)->first();
        if(!empty($escuela)){
            $especialidades = Especialidad::where('nues', $nues)
                            ->whereRaw('plan = (select max(plan) from actespe where nues = ?)', [$nues])
                            ->get();
        }

        return $especialidades;
    }

    public function especialidades_nuevo($nues_nueva, $nues_anterior, $espe)
    {
        $especialidades = [];
        $escuela = AdmisionEscuela::where('nues', $nues_nueva)->where('estado_especialidad', true)->where('estado', true)->first();
        if(!empty($escuela)){
            if($nues_nueva == $nues_anterior){
                $especialidades = Especialidad::where('nues', $nues_nueva)
                            ->where('numesp', '<>', $espe)
                            ->whereRaw('plan = (select max(plan) from actespe where nues = ?)', [$nues_nueva])
                            ->get();
            } else {
                $especialidades = Especialidad::where('nues', $nues_nueva)
                ->whereRaw('plan = (select max(plan) from actespe where nues = ?)', [$nues_nueva])
                ->get();
            }
        }

        return $especialidades;
    }

    public function especialidadesTraslados($nues, $ndoc)
    {
        $numesps = AlumnoEscuela::with('alumno:cui,dic')
        ->whereHas('alumno', function ($query) use($ndoc) {
            $query->where(function ($query) use($ndoc){
                $query->where('dic', 'D' . $ndoc)
                ->orWhere('dic', 'E' . $ndoc);
            })
                ->where('sede', '')
                ->where('cond', 'A');
        })
            ->where('nues', $nues)->get()->pluck('espe');
        
        $especialidades = [];
        $escuela = AdmisionEscuela::where('nues', $nues)->where('estado_especialidad', true)->where('estado', true)->first();
        if(!empty($escuela)){
            $especialidades = Especialidad::where('nues', $nues)
                            ->whereIn('numesp', $numesps)
                            ->whereRaw('plan = (select max(plan) from actespe where nues = ?)', [$nues])
                            ->get();
        }

        return $especialidades;
    }

    public function index(Request $request)
    {
        if(!$request->has('page')){
            return Inertia::render('Admin/Especialidades/Listar');
        }

        $query = Especialidad::select('nues','numesp','nomesp','plan')
            ->where('nomesp', 'like', '%' . $request->filter . '%'); 
        
        $sortby = $request->sortby;

        if ($sortby && !empty($sortby)) {                        
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
        }
        /*else {
            $query = $query->withTrashed();
        }  */      

        return $query->paginate($request->size);
    }  
}


