<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProcesoFaseStoreRequest;
use App\Http\Requests\ProcesoFaseUpdateRequest;
use App\Models\Postulante;
use App\Models\TipoExtraordinario;
use App\Models\ProcesoFase;
use App\Models\Proceso;
use App\Models\Fase;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class ProcesoFaseController extends Controller
{
    public function list(){
        $procesos = \DB::table('proceso_fases as pf')
            ->join('procesos as p', 'p.id', '=', 'pf.proceso_id')
            ->join('fases as f', 'f.id', '=', 'pf.fase_id')
            ->select('pf.id', 'pf.anho', 'pf.nombre', 'pf.proceso_id', 'pf.fase_id', 'p.descripcion as proceso', 'f.descripcion as fase')
            ->where('pf.activo', '=', true)
            ->orderBy('pf.id', 'ASC')
            ->get();
        
        $tipo_extraordinarios = TipoExtraordinario::where('estado', true)->select('id', 'descripcion')->get();
        $postulante = Postulante::with('user')->where('user_id', auth()->user()->id)->first();

        return Inertia::render('Modalidades/index', [
            'postulante' => $postulante,
            'procesos' => $procesos,
            'tipo_extraordinarios' => $tipo_extraordinarios,            
        ]);
    }

    public function index(Request $request)
    {
        if(!$request->has('page')){
            return Inertia::render('Admin/ProcesoFases/Listar');
        }

        /*$query = \DB::table('proceso_fases as pf')
        ->join('procesos as p', 'p.id', '=', 'pf.proceso_id')
        ->join('fases as f', 'f.id', '=', 'pf.fase_id')
        ->select('p.descripcion as proceso', 'f.descripcion as fase', 'pf.*')
        ->where('p.descripcion', 'like', '%' . $request->filter . '%');*/
        $query = ProcesoFase::with(['proceso', 'fase'])->whereHas('proceso', function ($query) use ($request) {
                    $query->where('descripcion', 'like', '%' . $request->filter . '%');
                })->orWhereHas('fase', function ($query) use ($request) {
                    $query->where('descripcion', 'like', '%' . $request->filter . '%');
                });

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

    public function show(ProcesoFase $proceso_fase){
        $procesos = Proceso::select('id as value', 'descripcion as text')->get();
        $fases = Fase::select('id as value', 'descripcion as text')->get();
        return Inertia::render('Admin/ProcesoFases/NuevoMostrar', compact('proceso_fase', 'procesos', 'fases'));
    }

    public function create()
    {
        $proceso_fase = null;
        $procesos = Proceso::select('id as value', 'descripcion as text')->get();
        $fases = Fase::select('id as value', 'descripcion as text')->get();
        return Inertia::render('Admin/ProcesoFases/NuevoMostrar', compact('proceso_fase', 'procesos', 'fases'));
    }

    public function store(ProcesoFaseStoreRequest $request)
    {
        /*$input = $request->validate([
            'proceso_id' => 'required',
            'fase_id' => 'required',
            'anho' => 'required',
            'activo' => 'required',
            'activo_insc' => 'required',
            'activo_reg' => 'required',
            /*'cambios'=> 'required',
            'inacti_insc_cpu' => 'required',
            'inacti_insc_ext' => 'required',
            'inacti_insc_ord' => 'required',
            'inacti_insc_fil' => 'required',
        ]);*/

        $proceso = Proceso::find($request->proceso_id);
        $fase = Fase::find($request->fase_id);

        $proceso_fase = new ProcesoFase;
        $proceso_fase->nombre = $proceso->descripcion." ".$fase->descripcion." ".$request->anho;
        $proceso_fase->proceso_id = $request->proceso_id;
        $proceso_fase->fase_id = $request->fase_id;
        $proceso_fase->anho = $request->anho;
        $proceso_fase->activo = $request->activo;
        $proceso_fase->activo_insc = $request->activo_insc;
        $proceso_fase->activo_reg = $request->activo_reg;
        $proceso_fase->activo_busqueda = $request->activo_busqueda;
        $proceso_fase->activo_conf = $request->activo_conf;
        $proceso_fase->descargar_carnet = $request->descargar_carnet;
        $proceso_fase->descargar_carnet_suficiencia = $request->descargar_carnet_suficiencia;
        $proceso_fase->cambio_carrera = $request->cambio_carrera;
        $proceso_fase->abreviatura = $this->getAbreviatura($request->proceso_id, $request->fase_id);
        if(!$proceso_fase->cambio_carrera){
            $proceso_fase->tipo_cambio_carrera = null;
        } else {
            $proceso_fase->tipo_cambio_carrera = $request->tipo_cambio_carrera;
        }
        /*$proceso_fase->cambios = $request->cambios;
        $proceso_fase->inacti_insc_cpu = $request->inacti_insc_cpu;
        $proceso_fase->inacti_insc_ext = $request->inacti_insc_ext;
        $proceso_fase->inacti_insc_ord = $request->inacti_insc_ord;
        $proceso_fase->inacti_insc_fil = $request->inacti_insc_fil;*/

        if ($proceso_fase->save()) {
            $result = ['successMessage' => 'Modalidad creada con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo crear la Modalidad'];
        }

        return redirect()->route('admin.proceso_fases.index')->with($result);
    }

    public function update(ProcesoFaseUpdateRequest $request, ProcesoFase $proceso_fase)
    {
        /*$request->validate([
            'proceso_id' => 'required',
            'fase_id' => 'required',
            'anho' => 'required',
            'activo' => 'required',
            'activo_insc' => 'required',
            'activo_reg' => 'required',
            /*'cambios'=> 'required',
            'inacti_insc_cpu' => 'required',
            'inacti_insc_ext' => 'required',
            'inacti_insc_ord' => 'required',
            'inacti_insc_fil' => 'required',
        ]);*/

        $proceso = Proceso::find($request->proceso_id);
        $fase = Fase::find($request->fase_id);

        $proceso_fase->nombre = $proceso->descripcion." ".$fase->descripcion." ".$request->anho;
        $proceso_fase->proceso_id = $request->proceso_id;
        $proceso_fase->fase_id = $request->fase_id;
        $proceso_fase->anho = $request->anho;
        $proceso_fase->activo = $request->activo;
        $proceso_fase->activo_insc = $request->activo_insc;
        $proceso_fase->activo_reg = $request->activo_reg;
        $proceso_fase->activo_busqueda = $request->activo_busqueda;
        $proceso_fase->activo_conf = $request->activo_conf;
        $proceso_fase->descargar_carnet = $request->descargar_carnet;
        $proceso_fase->descargar_carnet_suficiencia = $request->descargar_carnet_suficiencia;
        $proceso_fase->cambio_carrera = $request->cambio_carrera;
        $proceso_fase->abreviatura = $this->getAbreviatura($request->proceso_id, $request->fase_id);
        if(!$proceso_fase->cambio_carrera){
            $proceso_fase->tipo_cambio_carrera = null;
        } else {
            $proceso_fase->tipo_cambio_carrera = $request->tipo_cambio_carrera;
        }
        /*$proceso_fase->cambios = $request->cambios;
        $proceso_fase->inacti_insc_cpu = $request->inacti_insc_cpu;
        $proceso_fase->inacti_insc_ext = $request->inacti_insc_ext;
        $proceso_fase->inacti_insc_ord = $request->inacti_insc_ord;
        $proceso_fase->inacti_insc_fil = $request->inacti_insc_fil;*/

        if ($proceso_fase->update()) {
            $result = ['successMessage' => 'Actualizado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo actualizar'];
        }

        return redirect()->route('admin.proceso_fases.index')->with($result);
    }

    public function getAbreviatura($proceso, $fase){
        switch ($proceso) {
            case 1:
                return "O" . $fase;
                break;
            
            case 2:
                return "C" . $fase;
                break;

            case 3:
                return "E" . $fase;
                break;

            case 4:
                return "Q" . $fase;
                break;

            case 5:
                return "F" . $fase;
                break;
        }
    }

    public function destroy(ProcesoFase $proceso_fase){
        if ($proceso_fase->delete()) {
            $result = ['successMessage' => 'Modalidad eliminada con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo eliminar la Modalidad'];
        }

        return redirect()->back()->with($result);
    }

    public function restore($proceso_fase_id) 
    {                   
        try {
            $proceso_fase = ProcesoFase::withTrashed()->findOrFail($proceso_fase_id);
            $proceso_fase->restore();
            $result = ['successMessage' => 'Modalidad restaurada con éxito'];
        }
        catch(\Exception $e) {
            $result = ['errorMessage' => 'No se pudo restaurar la Modalidad'];
            \Log::warning('FaseController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
        }        

        return redirect()->back()->with($result);
    }

    public function findAllProcesoFases($year, $proceso_id)
    {
        $proceso_fases = ProcesoFase::select('id','id as value', 'nombre as text','proceso_id','anho as year','activo_insc','activo','activo_reg')
            ->where('anho', $year)->where('proceso_id', $proceso_id)
            ->get();
        return $proceso_fases;
    }
}
