<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProcesoFaseAulaStoreRequest;
use App\Http\Requests\ProcesoFaseAulaUpdateRequest;
use App\Models\Aula;
use App\Models\Turno;
use App\Models\Area;
use App\Models\ProcesoFase;
use App\Models\ProcesoFaseAula;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProcesoFaseAulaController extends Controller
{
    public function index(Request $request)
    {
        if(!$request->has('page')){
            return Inertia::render('Admin/ProcesoFaseAulas/Listar');
        }

        $query = ProcesoFaseAula::with(['modalidad', 'aula','turno','area'])->whereHas('modalidad', function ($query) use ($request) {
            $query->where('nombre', 'like', '%' . $request->filter . '%');
        })->orWhereHas('aula', function ($query) use ($request) {
            $query->where('nombre', 'like', '%' . $request->filter . '%');
        })->orderBy('id', 'ASC'); 

        $sortby = $request->sortby;

        if ($sortby && !empty($sortby)) {                        
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
        }
        else {
            $query = $query->withTrashed();
        }     

        return $query->paginate($request->size);
    }

    public function show(ProcesoFaseAula $proceso_fase_aula){
        $modalidades = ProcesoFase::select('id as value', 'nombre as text')->orderBy('id', 'DESC')->get();
        $aulas = Aula::select('id as value', 'nombre as text')->get();
        $turnos = Turno::select('id as value', 'descripcion as text')->get();
        $areas = Area::select('id as value', 'descripcion as text')->get();
        return Inertia::render('Admin/ProcesoFaseAulas/NuevoMostrar', compact('proceso_fase_aula', 'modalidades', 'aulas','turnos','areas'));
    }

    public function create()
    {
        $proceso_fase_aula = null;
        $modalidades = ProcesoFase::select('id as value', 'nombre as text')->orderBy('id', 'DESC')->get();
        $aulas = Aula::select('id as value', 'nombre as text')->get();
        $turnos = Turno::select('id as value', 'descripcion as text')->get();
        $areas = Area::select('id as value', 'descripcion as text')->get();
        return Inertia::render('Admin/ProcesoFaseAulas/NuevoMostrar', compact('proceso_fase_aula', 'modalidades', 'aulas','turnos','areas'));
    }

    public function store(ProcesoFaseAulaStoreRequest $request)
    {
        try {
            $proceso_fase_aula = new ProcesoFaseAula();
            $proceso_fase_aula->proceso_fase_id = $request->proceso_fase_id;
            $proceso_fase_aula->aula_id = $request->aula_id;
            $proceso_fase_aula->turno_id = $request->turno_id;
            $proceso_fase_aula->area_id = $request->area_id;
            // $proceso_fase_aula->capacidad = $request->capacidad;
            $proceso_fase_aula->capacidad = 0;
            $proceso_fase_aula->capacidad_maxima = $request->capacidad_maxima;

            $proceso_fase_aula->save();
            $result = ['successMessage' => 'Modalidad por aula creada con éxito'];

        } catch (\Throwable $e) {
            $result = ['errorMessage' => 'No se pudo crear la Modalidad por aula:'.$e->getMessage() ];
            \Log::warning('ProcesoFaseAulaController@store, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
            
        }
        return redirect()->route('admin.proceso_fase_aulas.index')->with($result);
    }

    public function update(ProcesoFaseAulaUpdateRequest $request, ProcesoFaseAula $proceso_fase_aula)
    {

        $proceso_fase_aula->proceso_fase_id = $request->proceso_fase_id;
        $proceso_fase_aula->proceso_fase_id = $request->proceso_fase_id;
        $proceso_fase_aula->aula_id = $request->aula_id;
        $proceso_fase_aula->turno_id = $request->turno_id;
        $proceso_fase_aula->area_id = $request->area_id;
        $proceso_fase_aula->capacidad = $request->capacidad;
        $proceso_fase_aula->capacidad_maxima = $request->capacidad_maxima;

        if ($proceso_fase_aula->update()) {
            $result = ['successMessage' => 'Actualizado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo actualizar'];
        }

        return redirect()->route('admin.proceso_fase_aulas.index')->with($result);
    }

    public function destroy(ProcesoFaseAula $proceso_fase_aula){
        if ($proceso_fase_aula->delete()) {
            $result = ['successMessage' => 'Modalidad por aula eliminada con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo eliminar la Modalidad por aula'];
        }

        return redirect()->back()->with($result);
    }

    public function restore($proceso_fase_aula_id) 
    {                   
        try {
            $proceso_fase_aula = ProcesoFaseAula::withTrashed()->findOrFail($proceso_fase_aula_id);
            $proceso_fase_aula->restore();
            $result = ['successMessage' => 'Modalidad por aula restaurada con éxito'];
        }
        catch(\Exception $e) {
            $result = ['errorMessage' => 'No se pudo restaurar la Modalidad por aula'];
            \Log::warning('ProcesoFaseAulaController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
        }        

        return redirect()->back()->with($result);
    }
}
