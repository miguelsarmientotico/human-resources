<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\AdmisionEscuela;
use App\Models\Escuela;
use App\Models\Postulante;
use App\Models\TipoExtraordinario;
use App\Models\ProcesoFase;
use App\Models\Proceso;
use App\Models\Fase;
use App\Http\Requests\AdmisionEscuelaStoreRequest;
use App\Http\Requests\AdmisionEscuelaUpdateRequest;

class AdmisionEscuelaController extends Controller
{
    public function index(Request $request)
    {
        if(!$request->has('page')){
            return Inertia::render('Admin/AdmisionEscuelas/Listar');
        }
      
        $query = Escuela::with('admision_escuela')->where('nive', 'Z')->orderBy('nesc', 'ASC');      

        $sortby = $request->sortby;

        if ($sortby && !empty($sortby)) {                        
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
        }       

        return $query->paginate($request->size);
    }

    public function show($nues) {
        $escuela = Escuela::where('nues', $nues)->first();
        $admision_escuela = AdmisionEscuela::where('nues', $nues)->first();

        return Inertia::render('Admin/AdmisionEscuelas/NuevoMostrar', compact('escuela', 'admision_escuela'));
    }

    public function create()
    {
        $proceso_fase = null;
        $procesos = Proceso::select('id as value', 'descripcion as text')->get();
        $fases = Fase::select('id as value', 'descripcion as text')->get();
        return Inertia::render('Admin/ProcesoFases/NuevoMostrar', compact('proceso_fase', 'procesos', 'fases'));
    }

    public function store(AdmisionEscuelaStoreRequest $request)
    {
        $admision_escuela = new AdmisionEscuela();

        $admision_escuela->nues = $request->nues;
        $admision_escuela->admision_area = $request->admision_area;
        $admision_escuela->estado_suficiencia = $request->estado_suficiencia;
        $admision_escuela->estado_especialidad = $request->estado_especialidad;
   
        if ($admision_escuela->save()) {
            $result = ['successMessage' => 'Admisión-Escuela creada con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo crear Admisión-Escuela'];
        }

        return redirect()->route('admin.admision_escuelas.index')->with($result);
    }

    public function update(AdmisionEscuelaUpdateRequest $request, AdmisionEscuela $admision_escuela)
    {
        $admision_escuela->admision_area = $request->admision_area;
        $admision_escuela->estado_suficiencia = $request->estado_suficiencia;
        $admision_escuela->estado_especialidad = $request->estado_especialidad;

        if ($admision_escuela->update()) {
            $result = ['successMessage' => 'Admisión-Escuela actualizada con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo actualizar Admisión-Escuela'];
        }

        return redirect()->route('admin.admision_escuelas.index')->with($result);
    }

    public function activar(AdmisionEscuela $admision_escuela)
    {
        $admision_escuela->estado = true;      

        if ($admision_escuela->update()) {
            $result = ['successMessage' => 'Admisión-Escuela activada con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo activar Admisión-Escuela'];
        }

        return redirect()->route('admin.admision_escuelas.index')->with($result);
    }

    public function desactivar(AdmisionEscuela $admision_escuela)
    {
        $admision_escuela->estado = false;      

        if ($admision_escuela->update()) {
            $result = ['successMessage' => 'Admisión-Escuela desactivada con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo desactivar Admisión-Escuela'];
        }

        return redirect()->route('admin.admision_escuelas.index')->with($result);
    }   
}
