<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Papeleta;
use App\Models\RolInformacionDocumentoLegajo;
use App\Models\DocumentoIdentidad;
use App\Models\InformacionRol;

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
        $papeleta->tipo_papeleta_id = $request->tipo_papeleta_id;
        $papeleta->fecha = $request->fecha;
        $papeleta->hora_salida = $request->hora_salida;
        $papeleta->hora_retorno_propuesto = $request->hora_retorno_propuesto;
        $papeleta->estado = 'Pendiente';
        $papeleta->user_id = \Auth::id();
        $papeleta->rol_informacion_documento_legajo_id = InformacionRol::find($request->informacion_rol_id)->rol_informacion_documento_legajo_id;

        //$papeleta->dependencia_origen_id = $request->dependencia_origen_id;
        if($request->tipo_papeleta_id == 2 || $request->tipo_papeleta_id == 3){
            $papeleta->dependencia_destino_id = null;
            $papeleta->destino = $request->destino;
        }else{
            $papeleta->dependencia_destino_id = $request->dependencia_destino_id;
            $papeleta->destino = null;
        }
        $papeleta->asunto = $request->asunto;
        //$papeleta->observaciones = $request->observaciones;
        
        if ($papeleta->save()) {
            $result = ['successMessage' => 'Papeleta de salida creado con éxito'];
        } else {
        $result = ['errorMessage' => 'No se pudo registrar la papeleta de salida'];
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
        $papeleta = Papeleta::where('id', $papeleta)->first();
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
        if($papeleta->rol_informacion_documento_legajo_id){
            $rol_informacion_documento_legajo = RolInformacionDocumentoLegajo::with('persona')->where('id',$papeleta->rol_informacion_documento_legajo_id)->first();
            $aux =  InformacionRol::where('rol_informacion_documento_legajo_id',$papeleta->rol_informacion_documento_legajo_id)->first();
            $papeleta->rol_informacion_documento_legajo_id = $aux->id;
            $info_rol = $aux;
            $documento_identidad = DocumentoIdentidad::select('id', 'persona_id', 'numero_documento')->where('persona_id', $rol_informacion_documento_legajo->persona->id)->orderBy('tipo_documento_id')->first();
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
        $papeleta->tipo_papeleta_id = $request->tipo_papeleta_id;
        $papeleta->fecha = $request->fecha;
        $papeleta->hora_salida = $request->hora_salida;
        $papeleta->hora_retorno_propuesto = $request->hora_retorno_propuesto;
        $papeleta->estado = 'Pendiente';
        $papeleta->user_id = \Auth::id();
        $papeleta->rol_informacion_documento_legajo_id = InformacionRol::find($request->informacion_rol_id)->rol_informacion_documento_legajo_id;
        //$papeleta->dependencia_origen_id = $request->dependencia_origen_id;
        if($request->tipo_papeleta_id == 2 || $request->tipo_papeleta_id == 3){
            $papeleta->dependencia_destino_id = null;
            $papeleta->destino = $request->destino;
        }else{
            $papeleta->dependencia_destino_id = $request->dependencia_destino_id;
            $papeleta->destino = null;
        }
        $papeleta->asunto = $request->asunto;
        //$papeleta->observaciones = $request->observaciones;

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
}
