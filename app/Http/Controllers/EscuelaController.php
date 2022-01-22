<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Escuela;
use App\Models\ProcesoEscuela;
use Inertia\Inertia;

class EscuelaController extends Controller
{
    public function pregrado()
    {
        $escuelas = Escuela::where('nive', 'Z')->orderBy('nesc')->get();
        return $escuelas;
    }
    
    public function pregradoTraslado($nues, $espe)
    {
        $escuela_actual = Escuela::find($nues);
        if($espe == 0){
            $nues_permitidas = Escuela::where('area', $escuela_actual->area)->where('nues', '<>', $nues)->get()->pluck('nues');
        } else {
            $nues_permitidas = Escuela::where('area', $escuela_actual->area)->get()->pluck('nues');
        }
        //$escuelas_academico = Escuela::where('area', $escuela_actual->area)->get()->pluck('nues');

        $escuelas = ProcesoEscuela::with([
            'admision_escuela' => function($query){            
                $query->where('estado',true);
            }, 
            'admision_escuela.escuela_dufa' => function($query) use($espe){            
                $query->select('nues', 'nesc')
                    ->where('nive', 'Z');
            }])
            /*->whereHas('admision_escuela', function ($query) use($escuela_actual, $escuelas_academico){
                $query->whereIn('nues', $escuelas_academico);
            })*/
            ->whereHas('admision_escuela', function ($query) use($nues_permitidas){
                $query->whereIn('nues', $nues_permitidas);
            })
            ->where('proceso_id', 3)
            ->where('tipo_extraordinario_id', 4)
            ->where('estado', true)
            ->get();

        return $escuelas;
    }

    public function index(Request $request)
    {
        if(!$request->has('page')){
            return Inertia::render('Admin/Escuelas/Listar');
        }

        $query = \DB::table('actescu')
            ->select('area','facu','nues','escu','nesc')
            ->where('nive', 'Z')
            ->where('nesc', 'like', '%' . $request->filter . '%'); 
        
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
