<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Papeleta;
use App\Models\RolInformacionDocumentoLegajo;

class PapeletaController extends Controller
{
    public function index(Request $request)
    {
        if(!$request->has('page')){
            return Inertia::render('Control/Papeletas/Listar');
          }
      
          $query = Papeleta::where('id', 'like', '%' . $request->filter . '%')
            ->orderBy('id', 'ASC');
      
          $sortby = $request->sortby;
      
          if ($sortby && !empty($sortby)) {                        
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
          }
          /* else {
            $query = $query->withTrashed();
          }  */     
      
          return $query->paginate($request->size);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $papeleta = null;
        return Inertia::render('Control/Papeletas/NuevoMostrar', compact('papeleta'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        
        /* $request->validate([
            'hora_inicio' => 'required',
            'hora_fin' => 'required',
            'fecha' => 'required',
            'informacion_rol_id' => 'required',
        ]); */
        $papeleta = new Papeleta;
        $papeleta->fecha_hora = $request->fecha . ' ' . $request->hora;
        $papeleta->estado = $request->estado;
        $papeleta->user_id = \Auth::id();
        $papeleta->informacion_rol_id = $request->informacion_rol_id;
        if ($papeleta->save()) {
            $result = ['successMessage' => 'Verificación creado con éxito'];
        } else {
        $result = ['errorMessage' => 'No se pudo registrar la verificación'];
        }
        return redirect()->route('control.papeletas.index')->with($result);
        
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Papeleta  $papeleta
     * @return \Illuminate\Http\Response
     */
    public function show($papeleta)
    {
        $papeleta = Papeleta::with('informacion_rol:id,rol_informacion_documento_legajo_id')->where('id', $papeleta)->first();
        $numero_documento = null;
        $info_rol = array();
        if($papeleta->informacion_rol && $papeleta->informacion_rol->rol_informacion_documento_legajo_id){
            $rol_informacion_documento_legajo = RolInformacionDocumentoLegajo::with('persona')->where('id', $papeleta->informacion_rol->rol_informacion_documento_legajo_id)->first();
            if($rol_informacion_documento_legajo->persona && $rol_informacion_documento_legajo->persona->id){
                $documento_identidad = DocumentoIdentidad::select('id', 'persona_id', 'numero_documento')->where('persona_id', $rol_informacion_documento_legajo->persona->id)->orderBy('tipo_documento_id')->first();
                if($documento_identidad && $documento_identidad->numero_documento){
                    $numero_documento = $documento_identidad->numero_documento;
                }
                $info_rol[0]['value'] = $papeleta->informacion_rol_id;
                $info_rol[0]['text'] = $rol_informacion_documento_legajo->categoria_trabajador->nombre . " - " . 
                                                $rol_informacion_documento_legajo->dependencia->nombre; 
            }
        }
        
        return Inertia::render('Control/Papeletas/NuevoMostrar', compact('papeleta', 'numero_documento', 'info_rol'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Papeleta  $papeleta
     * @return \Illuminate\Http\Response
     */
    public function edit(Papeleta $papeleta)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Models\Papeleta  $papeleta
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Papeleta $papeleta)
    {
        $papeleta->fecha_hora = $request->fecha . ' ' . $request->hora;
        $papeleta->estado = $request->estado;
        $papeleta->user_id = \Auth::id();
        $papeleta->informacion_rol_id = $request->informacion_rol_id;
        if ($papeleta->update()) {
        $result = ['successMessage' => 'Actualizado con éxito'];
        } else {
        $result = ['errorMessage' => 'No se pudo actualizar'];
        }

        return redirect()->route('control.papeletas.index')->with($result);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Papeleta  $papeleta
     * @return \Illuminate\Http\Response
     */
    public function destroy(Papeleta $papeleta)
    {
        if ($papeleta->delete()) {
            $result = ['successMessage' => 'Verificación eliminada con éxito'];
          } else {
            $result = ['errorMessage' => 'No se pudo eliminar la Verificación'];
          }
      
          return redirect()->back()->with($result);
    }

    public function restore($id) 
    {                   
        try {
        $papeleta = Papeleta::withTrashed()->findOrFail($id);
        $papeleta->restore();
        $result = ['successMessage' => 'Verificación restaurada con éxito'];
        }
        catch(\Exception $e) {
        $result = ['errorMessage' => 'No se pudo restaurar la Verificación'];
        \Log::warning('PapeletaController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
        }        

        return redirect()->back()->with($result);
    }

    public function index_aceptar_pepeletas(Request $request)
    {
        if(!$request->has('page')){
            return Inertia::render('Control/Papeletas/Listar');
        }

        $contrato = $this->contratoActual();

        if($contrato){
            $query = Papeleta::where('rol_informacion_documento_legajo_id', $contrato->id)
                    ->where(function ($query) use($request) {
                        $query->orWhere('fecha_inicio', 'like', '%' . $request->filter . '%')            
                        ->orWhere('fecha_fin', 'like', '%' . $request->filter . '%');
                    })
                    ->orderBy('id', 'DESC');
        }else{
            $query = array();
        }              

        $sortby = $request->sortby;

        if ($sortby && !empty($sortby)) {                        
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
        }
        else {
        // $query = $query->withTrashed();
        }      

        return $query->paginate($request->size);
    }

    public function contratoActual($jefe = false){
        $persona = Auth::user()->persona;
        if($persona){
            $contrato = RolInformacionDocumentoLegajo::with('dependencia.parent')->with('dependencia.sub_dependencias')
                                ->where('persona_id', $persona->id)
                                ->where('estado', 'A')
                                ->when($jefe, function ($query){
                                    return $query->where('es_jefe', true);
                                })
                                ->first();
        }else{
            $contrato = null;
        }
        
        return $contrato;
    }

    public function listarPapeletas(Request $request)
    {
        $contrato_jefe = $this->contratoActual(true);
        
        // if($contrato_jefe){
            // $sub_dependencias = Dependencia::where('parent_id', $contrato_jefe->dependencia_id)->pluck('id');
            // $previas_dependencia = PreviaVacaciones::with('vacaciones.previas')->with(['vacaciones.contrato.persona.documento_identidades.tipo_documento'=> function($query){
            //     $query->where('descripcion', 'DNI');
            //     }])
            //     ->select('fecha_inicio as start', 'fecha_fin as end', 'id', 'vacaciones_id')
            //     ->whereHas('vacaciones.contrato', function($query) use($contrato_jefe) {
            //         $query->where('dependencia_id', $contrato_jefe->dependencia_id)
            //             ->when($contrato_jefe->dependencia->parent, function ($query) use($contrato_jefe){
            //                 return $query->where('id', '<>', $contrato_jefe->id);
            //             });
            //     })
            //     ->whereHas('vacaciones', function($query){
            //         $query->whereIn('estado', ['Pendiente', 'Aceptado']);
            //             // ->where('num_sabados', '>=', 4)
            //             // ->where('num_domingos', '>=', 4)
            //             // ->where('dias_acumulados', 0);
            //     })
            //     ->get();

            // $previas_sub_dependencia = PreviaVacaciones::with('vacaciones.previas')->with(['vacaciones.contrato.persona.documento_identidades.tipo_documento'=> function($query){
            //     $query->where('descripcion', 'DNI');
            //     }])
            //     ->select('fecha_inicio as start', 'fecha_fin as end', 'id', 'vacaciones_id')
            //     ->whereHas('vacaciones.contrato', function($query) use($sub_dependencias) {
            //         $query->whereIn('dependencia_id', $sub_dependencias)
            //             ->where('es_jefe', true);
            //     })
            //     ->whereHas('vacaciones', function($query){
            //         $query->whereIn('estado', ['Pendiente', 'Aceptado']);
            //         // ->where('num_sabados', '>=', 4)
            //         // ->where('num_domingos', '>=', 4);
            //         // ->where('dias_acumulados', 0);
            //     })
            //     ->get();

            // //$previas = array_merge((array)$previas_dependencia, (array)$previas_sub_dependencia);
            // $merged = $previas_dependencia->merge($previas_sub_dependencia);
            // $papeletas = $merged->all();
        // }else{
        //     $papeletas = array();
        // }

        $papeletas = Papeleta::with('contrato.persona', 'dependencia_destino')
                    ->whereIn('estado', ['Pendiente', 'Aceptado'])
                    ->get();

        return $papeletas;
    }

    public function listarPapeletasRetorno(Request $request)
    {
        $contrato_jefe = $this->contratoActual(true);
        
        if($contrato_jefe){
            $papeletas = Papeleta::with('contrato.persona', 'dependencia_destino')
                    // ->where('dependencia_destino_id', $contrato_jefe->dependencia_id)
                    ->where('estado', 'Aceptado')
                    ->whereNotNull('jefe_id')
                    ->get();
        }else{
            $papeletas = array();
        }

        return $papeletas;
    }

    public function actualizarPapeleta(Request $request, Papeleta $papeleta)
    {
        try {
            $papeleta->estado = $request->estado;
            // if($request->estado == 'Aceptado'){
            //     $vacaciones->user_id = Auth::id();
            // }else if($request->estado == 'Observado'){
            //     $vacaciones->observacion = $request->observacion;
            //     $vacaciones->user_id = Auth::id();
            // }
            $papeleta->jefe_id = Auth::id();
            $papeleta->update();

            if($request->estado == 'Aceptado'){
                $result = ['successMessage' => 'Papeleta aceptada con Éxito','error' => false];
            }else if($request->estado == 'Rechazado'){
                $result = ['successMessage' => 'Papeleta rechazada con Éxito','error' => false];
            }
        } catch (\Throwable $e) {
            Log::warning('PapeletaController@actualizarPapeleta, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $result = ['errorMessage' => 'No se pudo actualizar la Papeleta','error' => true];
        }
        
        return $result;
    }

    public function retornoPapeleta(Request $request, Papeleta $papeleta)
    {
        try {
            $papeleta->hora_retorno = $request->hora_retorno;
            $papeleta->jefe_retorno_id = Auth::id();
            $papeleta->update();

            $result = ['successMessage' => 'Papeleta actualizada con Éxito','error' => false];
        } catch (\Throwable $e) {
            Log::warning('PapeletaController@retornoPapeleta, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $result = ['errorMessage' => 'No se pudo actualizar la Papeleta','error' => true];
        }
        
        return $result;
    }
}
