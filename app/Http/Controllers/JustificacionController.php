<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Justificacion;
use App\Models\Asistencia;
use App\Models\Persona;
use App\Models\Archivo;
use App\Models\RolInformacionDocumentoLegajo;
use App\Models\DocumentoIdentidad;
use App\Models\DocumentoLegajo;
use App\Models\InformacionRol;
use App\Models\TipoDocumentoLegajo;
use Validator;

class JustificacionController extends Controller
{
    public function index(Request $request)
    {
        if(!$request->has('page')){
            return Inertia::render('Control/Justificaciones/Listar');
          }
      
          $query = Asistencia::with('informacion_rol:id,rol_informacion_documento_legajo_id', 'informacion_rol.rol_informacion_documento_legajo:id,persona_id', 'informacion_rol.rol_informacion_documento_legajo.persona:id,nombres,apellido_paterno,apellido_materno')
            ->where('estado','like','Incompleta%')
            ->whereHas('informacion_rol.rol_informacion_documento_legajo.persona', function ($query) use($request) {
                $query->where(\DB::raw("UPPER(CONCAT(apellido_paterno, ' ', apellido_materno,' ',nombres ))"), 'like', '%' . strtoupper($request->filter) . '%');
            })
            ->orderBy('id', 'ASC');
      
          $sortby = $request->sortby;
      
          if ($sortby && !empty($sortby)) {                        
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
          }
          else {
            //$query = $query->withTrashed();
          }      
      
          return $query->paginate($request->size);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $justificacion = null;
        return Inertia::render('Control/Justificaciones/NuevoMostrar', compact('justificacion'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreJustificacionRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // $newData = $request->all();
        // $form = json_decode($newData['from']);
        $form = json_decode($request->from, true);
        $validator = Validator::make($form, [
            // 'hora_inicio' => 'required',
            // 'hora_fin' => 'required',
            'fecha' => 'required',
            'estado' => 'required',
            'informacion_rol_id' => 'required',
            'justificacion' => 'required'
        ]);
        if ($validator->fails()) {
            return redirect()->back()
                        ->withErrors($validator)
                        ->withInput();
        }
        $asistencia = new Asistencia;
        $asistencia->hora_inicio = null;//$form->hora_inicio;
        $asistencia->hora_fin = null;//$form->hora_fin;
        $asistencia->fecha = $form['fecha'];
        $asistencia->estado = $form['estado'];
        $asistencia->user_id = \Auth::id();
        $asistencia->informacion_rol_id = $form['informacion_rol_id'];
        
        try {
            \DB::beginTransaction();
            $documento_legajo = null;
            if($form['justificacion']){
                $justificacion = new Justificacion();
                $justificacion->descripcion = $form['justificacion'];
                //$justificacion->justificacion_id = $form->id;

                if($request->hasfile('documento')){
                    $request->validate([
                        'documento' => 'file|mimes:pdf|max:2048',
                    ]);
    
                    $tipo_documento_legajo = TipoDocumentoLegajo::find(11);//JUSTIFICACION
                    //$discapacidad = TipoDiscapacidad::find($form->tipo_discapacidad_id);
                    $informacion_rol = InformacionRol::find($form['informacion_rol_id']);
                    $rol_informacion_documento_legajo = RolInformacionDocumentoLegajo::find($informacion_rol->rol_informacion_documento_legajo_id);
                    $file = $request->file('documento');
                    $name = $this->getNombreArchivo($tipo_documento_legajo->nombre, $form['justificacion'], $rol_informacion_documento_legajo->persona_id);
                    $persona = Persona::find($rol_informacion_documento_legajo->persona_id);
                    $file->move(\Storage::path($persona->path), $name);
    
                    $archivo= new Archivo();
                    $archivo->path = $persona->path .'/'. $name;
                    $archivo->nombre = $name;
                    $archivo->extension = $tipo_documento_legajo->extension;
                    $archivo->mime = $tipo_documento_legajo->mime;
                    $archivo->estado = true;
                    $archivo->uploaded_at = now();
                    $archivo->user_id = auth()->user()->id;
                    $archivo->save();
        
                    $documento_legajo = new DocumentoLegajo();
                    $documento_legajo->archivo_id = $archivo->id;
                    $documento_legajo->tipo_documento_legajo_id = $tipo_documento_legajo->id;
                    $documento_legajo->save();

                    $justificacion->documento_legajos_id = $documento_legajo->id;
                }
                $asistencia->save();
            }
            $justificacion->asistencia_id = $asistencia->id;
            $justificacion->save();
            \DB::commit();
            $result = ['successMessage' => 'Justificación agregada exitosamente!'];
            // $msg = "Justificacion modificada exitosamente!";
            // return response()->json(['status' => true, 'mensaje' => $msg, 'justificacion_id' => $justificacion->id]);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('JustificacionController, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            $result = ['errorMessage' => 'No se pudo agregar la justificación.'];
            // $msg = "No se pudo agregar la justificacion.";
            // return response()->json(['status' => false, 'mensaje' => $msg, 'justificacion_id' => null]);
        }

        return redirect()->route('control.justificaciones.index')->with($result);
        
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Justificacion  $justificacion
     * @return \Illuminate\Http\Response
     */
    public function show($asistencia)
    {
        $asistencia = Asistencia::with('justificaciones.documento_legajo','informacion_rol:id,rol_informacion_documento_legajo_id')->where('id', $asistencia)->first();
        $numero_documento = null;
        $apellidos_nombres = null;
        $info_rol = array();
        if($asistencia->informacion_rol && $asistencia->informacion_rol->rol_informacion_documento_legajo_id){
            $rol_informacion_documento_legajo = RolInformacionDocumentoLegajo::with('persona')->where('id', $asistencia->informacion_rol->rol_informacion_documento_legajo_id)->first();
            $apellidos_nombres = $rol_informacion_documento_legajo->persona->apellido_paterno.' '.$rol_informacion_documento_legajo->persona->apellido_materno.', '.$rol_informacion_documento_legajo->persona->nombres;
            if($rol_informacion_documento_legajo->persona && $rol_informacion_documento_legajo->persona->id){
                $documento_identidad = DocumentoIdentidad::select('id', 'persona_id', 'numero_documento')->where('persona_id', $rol_informacion_documento_legajo->persona->id)->orderBy('tipo_documento_id')->first();
                if($documento_identidad && $documento_identidad->numero_documento){
                    $numero_documento = $documento_identidad->numero_documento;
                }
                $info_rol[0]['value'] = $asistencia->informacion_rol_id;
                $info_rol[0]['text'] = $rol_informacion_documento_legajo->categoria_trabajador->nombre . " - " . 
                                                $rol_informacion_documento_legajo->dependencia->nombre; 
            }
        }
        
        return Inertia::render('Control/Justificaciones/NuevoMostrar', compact('asistencia', 'numero_documento', 'info_rol','apellidos_nombres'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Justificacion  $justificacion
     * @return \Illuminate\Http\Response
     */
    public function edit(Justificacion $justificacion)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateJustificacionRequest  $request
     * @param  \App\Models\Justificacion  $justificacion
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Asistencia $asistencia)
    {
        // $newData = $request->all();
        // $form = json_decode($newData['form']);
        \Log::info($request);
        $form = json_decode($request->from, true);
        \Log::info($form);
        $validator = Validator::make($form, [
            // 'hora_inicio' => 'required',
            // 'hora_fin' => 'required',
            'fecha' => 'required',
            'estado' => 'required',
            'informacion_rol_id' => 'required',
            'justificacion' => 'required'
        ]);
        if ($validator->fails()) {
            return redirect()->back()
                        ->withErrors($validator)
                        ->withInput();
        }

        $asistencia->hora_inicio = $form['hora_inicio'];
        $asistencia->hora_fin = $form['hora_fin'];
        $asistencia->fecha = $form['fecha'];
        $asistencia->estado = $form['estado'];
        $asistencia->user_id = \Auth::id();
        $asistencia->informacion_rol_id = $form['informacion_rol_id'];
        try {
            \DB::beginTransaction();
            $documento_legajo = null;
            if($form['justificacion']){
                $justificacion = new Justificacion();
                $justificacion->descripcion = $form['justificacion'];
                $justificacion->asistencia_id = $form['id'];

                if($request->hasfile('documento')){
                    $this->validate($request, [
                        'documento' => 'file|mimes:pdf|max:2048',
                    ]);
    
                    $tipo_documento_legajo = TipoDocumentoLegajo::find(11);//JUSTIFICACION
                    //$discapacidad = TipoDiscapacidad::find($form->tipo_discapacidad_id);
                    $informacion_rol = InformacionRol::find($form['informacion_rol_id']);
                    $rol_informacion_documento_legajo = RolInformacionDocumentoLegajo::find($informacion_rol->rol_informacion_documento_legajo_id);
                    $file = $request->file('documento');
                    $name = $this->getNombreArchivo($tipo_documento_legajo->nombre, $form['justificacion'], $rol_informacion_documento_legajo->persona_id);
                    $persona = Persona::find($rol_informacion_documento_legajo->persona_id);
                    $file->move(\Storage::path($persona->path), $name);
    
                    $archivo= new Archivo();
                    $archivo->path = $persona->path .'/'. $name;
                    $archivo->nombre = $name;
                    $archivo->extension = $tipo_documento_legajo->extension;
                    $archivo->mime = $tipo_documento_legajo->mime;
                    $archivo->estado = true;
                    $archivo->uploaded_at = now();
                    $archivo->user_id = auth()->user()->id;
                    $archivo->save();
        
                    $documento_legajo = new DocumentoLegajo();
                    $documento_legajo->archivo_id = $archivo->id;
                    $documento_legajo->tipo_documento_legajo_id = $tipo_documento_legajo->id;
                    $documento_legajo->save();

                    $justificacion->documento_legajos_id = $documento_legajo->id;
                }
                $justificacion->save();
                
            }
            $asistencia->update();
            \DB::commit();
            // $msg = "Asistencia modificada exitosamente!";
            // return response()->json(['status' => true, 'mensaje' => $msg, 'asistencia_id' => $asistencia->id]);
            $result = ['successMessage' => 'Justificación modificada exitosamente!'];
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('JustificacionController, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            // $msg = "No se pudo modificar la asistencia.";
            // return response()->json(['status' => false, 'mensaje' => $msg, 'asistencia_id' => null]);
            $result = ['errorMessage' => 'No se pudo modificar la justificación.'];
        }
        return redirect()->route('control.justificaciones.index')->with($result);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Justificacion  $justificacion
     * @return \Illuminate\Http\Response
     */
    public function destroy(Asistencia $asistencia)
    {
        if ($asistencia->delete()) {
            $result = ['successMessage' => 'Asistencia eliminada con éxito'];
          } else {
            $result = ['errorMessage' => 'No se pudo eliminar la Asistencia'];
          }
      
          return redirect()->back()->with($result);
    }

    public function restore($id) 
    {                   
        try {
        $asistencia = Asistencia::withTrashed()->findOrFail($id);
        $asistencia->restore();
        $result = ['successMessage' => 'Asistencia restaurada con éxito'];
        }
        catch(\Exception $e) {
        $result = ['errorMessage' => 'No se pudo restaurar la Asistencia'];
        \Log::warning('AsistenciasController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
        }        

        return redirect()->back()->with($result);
    }

    public function getNombreArchivo($documento_legajo, $descripcion, $num_doc){
        return strtolower($this->eliminar_acentos($documento_legajo.'_'.$descripcion.'_'.$num_doc.'_'.now()->format('Y-M-D_H:m:s').'.pdf'));
    }
    function eliminar_acentos($cadena){
        //Reemplazamos la A y a
		$cadena = str_replace(
            array('Á', 'À', 'Â', 'Ä', 'á', 'à', 'ä', 'â', 'ª'),
            array('A', 'A', 'A', 'A', 'a', 'a', 'a', 'a', 'a'),
            $cadena
            );
     
            //Reemplazamos la E y e
            $cadena = str_replace(
            array('É', 'È', 'Ê', 'Ë', 'é', 'è', 'ë', 'ê'),
            array('E', 'E', 'E', 'E', 'e', 'e', 'e', 'e'),
            $cadena );
     
            //Reemplazamos la I y i
            $cadena = str_replace(
            array('Í', 'Ì', 'Ï', 'Î', 'í', 'ì', 'ï', 'î'),
            array('I', 'I', 'I', 'I', 'i', 'i', 'i', 'i'),
            $cadena );
     
            //Reemplazamos la O y o
            $cadena = str_replace(
            array('Ó', 'Ò', 'Ö', 'Ô', 'ó', 'ò', 'ö', 'ô'),
            array('O', 'O', 'O', 'O', 'o', 'o', 'o', 'o'),
            $cadena );
     
            //Reemplazamos la U y u
            $cadena = str_replace(
            array('Ú', 'Ù', 'Û', 'Ü', 'ú', 'ù', 'ü', 'û'),
            array('U', 'U', 'U', 'U', 'u', 'u', 'u', 'u'),
            $cadena );
     
            //Reemplazamos la N, n, C y c
            $cadena = str_replace(
            array('Ñ', 'ñ', 'Ç', 'ç'),
            array('N', 'n', 'C', 'c'),
            $cadena
            );
            
            return $cadena;
    }
}
