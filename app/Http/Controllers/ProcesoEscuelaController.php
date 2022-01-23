<?php

namespace App\Http\Controllers;

use App\Models\Postulante;
use App\Models\TipoExtraordinario;
use App\Models\ProcesoFase;
use App\Models\ProcesoEscuela;
use App\Models\Proceso;
use App\Models\Fase;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProcesoEscuelaController extends Controller
{
    public function list(Request $request, $proceso_id, $tipo_extraordinario_id = '')
    {
        if(!$request->has('page')){
            return Inertia::render('Admin/Procesos/ProcesoEscuelas/Listar', compact('proceso_id', 'tipo_extraordinario_id'));
        }

        $query = ProcesoEscuela::with([
            'admision_escuela' => function($query){            
                $query->where('estado',true);
            }, 
            'admision_escuela.escuela_dufa' => function($query) use ($request){            
                $query->select('nues', 'nesc')
                    ->where('nesc', 'like', '%' . $request->filter . '%')
                    ->where('nive', 'Z');
            }])
            ->where('proceso_id', $proceso_id)
            ->where('tipo_extraordinario_id', $tipo_extraordinario_id ?: null);

        $sortby = $request->sortby;

        if ($sortby && !empty($sortby)) {                        
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
        }      

        return $query->paginate($request->size);
    }

    public function bring(Request $request)
    {
        $request->validate([
            'proceso_id' => 'required|integer',
            'tipo_extraordinario_id' => 'nullable|size:1'
        ]);

        $escuelas_a_procesar = \DB::table('admision_escuelas as a', 'a.id')
            ->leftJoin('proceso_escuelas as p', function ($join) use($request){
                $join->on('a.id', '=', 'p.admision_escuela_id')
                    ->where('p.proceso_id', $request->proceso_id)
                    ->where('p.tipo_extraordinario_id', $request->tipo_extraordinario_id?:null);
            })
            ->select('a.id')
            ->where('a.estado', true)
            ->whereNull('p.admision_escuela_id')
            ->get();

        $to_insert = [];
        $payload = [
            'proceso_id' => $request->proceso_id,
            'tipo_extraordinario_id' => $request->tipo_extraordinario_id ?: null,
            'estado' => true
        ];
        
        foreach($escuelas_a_procesar as $e){
            $payload['admision_escuela_id'] = $e->id;
            $to_insert[] = $payload;
        }

        $status = true;
        if(count($to_insert) > 0){
            $status = \DB::table('proceso_escuelas')->insertOrIgnore($to_insert);
        }

        if($status){
            $result = ['successMessage' => 'Se procesaron las escuelas de admision disponibles para el proceso.'];
        } else {
            $result = ['errorMessage' => 'Algo salio mal, no se pudo insertar las escuelas.'];
        }

        return redirect()->back()->with($result);
    }

    public function changeStatus(Request $request)
    {
        $request->validate([
            'proceso_id' => 'required|integer',
            'tipo_extraordinario_id' => 'nullable|size:1',
            'admision_escuela_id' => 'required|integer',
            'estado' => 'required|boolean'
        ]);

        $pe = ProcesoEscuela::where('proceso_id', $request->proceso_id)
            ->where('tipo_extraordinario_id', $request->tipo_extraordinario_id ?: null)
            ->where('admision_escuela_id', $request->admision_escuela_id)
            ->first();

        $pe->estado = $request->estado;

        if($pe->update()){
            $result = ['successMessage' => 'Se actualizo con exito.'];
        } else {
            $result = ['errorMessage' => 'Algo salio mal, no se pudo actualizar.'];
        }

        return redirect()->back()->with($result);
    }

    public function remove($proceso_id, $admision_escuela_id, $tipo_extraordinario_id = null){
        $pe = ProcesoEscuela::where('proceso_id', $proceso_id)
            ->where('admision_escuela_id', $admision_escuela_id)
            ->where('tipo_extraordinario_id', $tipo_extraordinario_id?:null)
            ->first();
        
        if ($pe->delete()) {
            $result = ['successMessage' => 'Escuela eliminada con éxito del proceso'];
        } else {
            $result = ['errorMessage' => 'No se pudo eliminar la escuela del proceso'];
        }

        return redirect()->back()->with($result);
    }
}