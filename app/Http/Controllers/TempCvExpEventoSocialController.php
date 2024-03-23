<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTempCvExpEventoSocialRequest;
use App\Http\Requests\UpdateTempCvExpEventoSocialRequest;
use App\Models\TempCvExpEventoSocial;
use Illuminate\Http\UploadedFile;
use Illuminate\Http\Request;
use App\Models\Persona;
use App\Models\TempInfoCv;
use App\Models\Archivo;
use App\Models\TipoDocumentoLegajo;
use App\Models\DocumentoLegajo;
use Illuminate\Http\File;
use Inertia\Inertia;


class TempCvExpEventoSocialController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreTempCvExpEventoSocialRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // $this->validate($request, [
        //     'educacion' => 'required',         
        // ]);

        // $info_validacion = Persona::select('info_validaciones.*','personas.id as persona_id')
        // ->join('validaciones', 'validaciones.persona_id', 'personas.id')
        // ->join('info_validaciones', 'info_validaciones.validacion_id', 'validaciones.id')
        // ->where('personas.correo_institucional', auth()->user()->email)->get()
        // ->where('tipo_validacion_id',9)->first();
        //  $info_info_cv = TempInfoCv::where('info_validacion_id',$info_validacion->validacion_id)->first();

        $info_validacion = Persona::select('info_validaciones.*','personas.id as persona_id')
        ->join('validaciones', 'validaciones.persona_id', 'personas.id')
        ->join('info_validaciones', 'info_validaciones.validacion_id', 'validaciones.id')
        ->where('validaciones.formulario_validacion_tipo_id','=',2)
        ->where('personas.correo_institucional', auth()->user()->email)
        ->where('tipo_validacion_id',15)->first();
    
        $newData = $request->all();
        $form_evento_social = json_decode($newData['eventoSocial']);
        $form_documentos = $request->file('documentos');
        try {
            \DB::beginTransaction();
            $lista_estudios = [];      
            $j = 0;
            if($form_evento_social[0]->id == null){
                foreach($form_evento_social as $data){            
                     $jsonData = json_encode($data, JSON_PRETTY_PRINT);
                     \Log::info("La data es  ".$jsonData);
                     $registro_evento_social = new TempCvExpEventoSocial;
                     $registro_evento_social->info_validacion_id = $info_validacion->id;
                     $registro_evento_social->tipo_actividad = $data->tipo_actividad;
                     $registro_evento_social->tipo_participacion = "";
                     $registro_evento_social->asesor_tesis = $data->asesor_tesis;
                     $registro_evento_social->proyecto_investigacion = $data->proyecto_investigacion;
                     $registro_evento_social->produccion_cientifica = $data->produccion_cientifica;
                     $registro_evento_social->registro_propiedad_intelectual = $data->registro_propiedad_intelectual;
                     $registro_evento_social->patente_producto = $data->patente_producto;
                     $registro_evento_social->fecha = "12/12/2023";

                     //PRIMER NIVEL
                     $registro_evento_social->linea_investigacion = $data->linea_investigacion;
                     $registro_evento_social->docente_investigador = $data->docente_investigador;
                     $registro_evento_social->docente_renacyt = $data->docente_renacyt;
                     $registro_evento_social->codigo_registro = $data->codigo_registro;
                     $registro_evento_social->nivel = $data->nivel;

                     //ASESOR TESIS
                     $registro_evento_social->universidad = $data->universidad;
                     $registro_evento_social->titulo = $data->titulo;
                     $registro_evento_social->tesista = $data->tesista;
                     $registro_evento_social->linea_academica_profesional = $data->linea_academica_profesional;
                     $registro_evento_social->tipo_programa = $data->tipo_programa;
                     $registro_evento_social->fecha_aceptacion = $data->fecha_aceptacion;

                      //PROYECTO DE INVESTIGACION CIENTIFICA
                    $registro_evento_social->area_investigacion = $data->area_investigacion;
                    $registro_evento_social->investigador_principal = $data->investigador_principal;
                    $registro_evento_social->otros_investigador = $data->otros_investigador;
                    $registro_evento_social->entidad_financia = $data->entidad_financia;
                    $registro_evento_social->fecha_inicio = $data->fecha_inicio;
                    $registro_evento_social->fecha_fin = $data->fecha_fin;

                    //PRODUCCION CIENTIFICA
                    $registro_evento_social->tipo_produccion =  $data->tipo_produccion;
                    $registro_evento_social->primer_autor_editor =  $data->primer_autor_editor;
                    $registro_evento_social->fecha_publicacion =  $data->fecha_publicacion;
                    $registro_evento_social->editorial =  $data->editorial;

                    // REGISTRO DE DERECHO DE PROPIEDAD
                    $registro_evento_social->titulo_propiedad_intelectual =  $data->titulo_propiedad_intelectual;
                    $registro_evento_social->pais_registro =  $data->pais_registro;

                    //PATENTES
                    $registro_evento_social->tipo_desarrollo =  $data->tipo_desarrollo;
                    $registro_evento_social->denominacion  = $data->denominacion;

                     
                     if ($form_documentos[$j]) {
                        $tipo_documento_legajo = TipoDocumentoLegajo::find(12);
                        //Nombre del Documento
                        $nombreDocumento = $form_documentos[$j]->getClientOriginalName();
                        $name = $this->getNombreArchivo($tipo_documento_legajo->nombre, "CV_EVENTO_SOCIAL_".$data->tipo_actividad, $info_validacion->persona_id);
                        $persona = Persona::find($info_validacion->persona_id);
                       
                        $form_documentos[$j]->move(\Storage::path($persona->path), $name);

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

                        $registro_evento_social->archivo_id = $archivo->id;
                        $registro_evento_social->save();
                        $lista_estudios[] =$registro_evento_social;
                        $j++;
                     }
                }
            }
            \DB::commit();
            $msg = "Datos de Evento Social registrados exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg,'lista_evento_social'=>$lista_estudios]);

        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('TempCvEstudioController@store, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
            $msg = "No se pudo registrar Actividad Social.";
            return response()->json(['status' => false, 'mensaje' => $msg, 'No se pudo registrar' => null]);
        }

    }

    public function actualizarEventoSocialDocente(Request $request, TempCvExpEventoSocial $cveventosocialdocente)
    {
       
        $newData = $request->all();
        $form_evento_social = json_decode($newData['eventoSocial']);
        $form_documentos = $request->file('documentos');

        // $info_validacion = Persona::select('info_validaciones.*','personas.id as persona_id')
        // ->join('validaciones', 'validaciones.persona_id', 'personas.id')
        // ->join('info_validaciones', 'info_validaciones.validacion_id', 'validaciones.id')
        // ->where('personas.correo_institucional', auth()->user()->email)->get()
        // ->where('tipo_validacion_id',9)->first();
        //  $info_info_cv = TempInfoCv::where('info_validacion_id',$info_validacion->validacion_id)->first();
        $info_validacion = Persona::select('info_validaciones.*','personas.id as persona_id')
        ->join('validaciones', 'validaciones.persona_id', 'personas.id')
        ->join('info_validaciones', 'info_validaciones.validacion_id', 'validaciones.id')
        ->where('validaciones.formulario_validacion_tipo_id','=',2)
        ->where('personas.correo_institucional', auth()->user()->email)
        ->where('tipo_validacion_id',15)->first();

         $jsonData2 = json_encode($form_evento_social, JSON_PRETTY_PRINT);
         \Log::info("Mi Lista es".$jsonData2);
        try{
            $j = 0;
            \DB::beginTransaction();
            foreach($form_evento_social as $data){   
                if($data->id!==null){
                    $jsonData1 = json_encode($data, JSON_PRETTY_PRINT);
                    
                    $mi_evento_social = TempCvExpEventoSocial::find($data->id);
                    $mi_evento_social->tipo_actividad = $data->tipo_actividad;
                    $mi_evento_social->tipo_participacion ="";
                    $mi_evento_social->fecha = "12/12/2023";
                    $mi_evento_social->asesor_tesis = $data->asesor_tesis;
                    $mi_evento_social->proyecto_investigacion = $data->proyecto_investigacion;
                    $mi_evento_social->produccion_cientifica = $data->produccion_cientifica;
                    $mi_evento_social->registro_propiedad_intelectual = $data->registro_propiedad_intelectual;
                    $mi_evento_social->patente_producto = $data->patente_producto;

                     //PRIMER NIVEL
                    $mi_evento_social->linea_investigacion = $data->linea_investigacion;
                    $mi_evento_social->docente_investigador = $data->docente_investigador;
                    $mi_evento_social->docente_renacyt = $data->docente_renacyt;
                    $mi_evento_social->codigo_registro = $data->codigo_registro;
                    $mi_evento_social->nivel = $data->nivel;

                    //ASESOR TESIS
                    $mi_evento_social->universidad = $data->universidad;
                    $mi_evento_social->titulo = $data->titulo;
                    $mi_evento_social->tesista = $data->tesista;
                    $mi_evento_social->linea_academica_profesional = $data->linea_academica_profesional;
                    $mi_evento_social->tipo_programa = $data->tipo_programa;
                    $mi_evento_social->fecha_aceptacion = $data->fecha_aceptacion;
                    
                    //PROYECTO DE INVESTIGACION CIENTIFICA
                    $mi_evento_social->area_investigacion = $data->area_investigacion;
                    $mi_evento_social->investigador_principal = $data->investigador_principal;
                    $mi_evento_social->otros_investigador = $data->otros_investigador;
                    $mi_evento_social->entidad_financia = $data->entidad_financia;
                    $mi_evento_social->fecha_inicio = $data->fecha_inicio;
                    $mi_evento_social->fecha_fin = $data->fecha_fin;

                    //PRODUCCION CIENTIFICA
                    $mi_evento_social->tipo_produccion =  $data->tipo_produccion;
                    $mi_evento_social->primer_autor_editor =  $data->primer_autor_editor;
                    $mi_evento_social->fecha_publicacion =  $data->fecha_publicacion;
                    $mi_evento_social->editorial =  $data->editorial;
  
                    // REGISTRO DE DERECHO DE PROPIEDAD
                    $mi_evento_social->titulo_propiedad_intelectual =  $data->titulo_propiedad_intelectual;
                    $mi_evento_social->pais_registro =  $data->pais_registro;

                    //PATENTES
                    $mi_evento_social->tipo_desarrollo =  $data->tipo_desarrollo;
                    $mi_evento_social->denominacion  = $data->denominacion;


                    if($data->update_file){
                        \Log::info("Mi Lista es");
                        $tipo_documento_legajo1 = TipoDocumentoLegajo::find(12);
                        $name1 = $this->getNombreArchivo($tipo_documento_legajo1->nombre, "CV_EVENTO_SOCIAL_".$data->tipo_actividad, $info_validacion->persona_id);
                        $persona1 = Persona::find($info_validacion->persona_id);
                        $nombreDocumento = $form_documentos[$j]->getClientOriginalName();
                        // \Log::info("Archivo se modifico:".$nombreDocumento);
                        $form_documentos[$j]->move(\Storage::path($persona1->path), $name1);
                        
                        $archivo1= new Archivo();
                        $archivo1->path = $persona1->path .'/'. $name1;
                        $archivo1->nombre = $name1;
                        $archivo1->extension = $tipo_documento_legajo1->extension;
                        $archivo1->mime = $tipo_documento_legajo1->mime;
                        $archivo1->estado = true;
                        $archivo1->uploaded_at = now();
                        $archivo1->user_id = auth()->user()->id;
                        $archivo1->save();
            
                        $documento_legajo = new DocumentoLegajo();
                        $documento_legajo->archivo_id = $archivo1->id;
                        $documento_legajo->tipo_documento_legajo_id = $tipo_documento_legajo1->id;
                        $documento_legajo->save();

                        $mi_evento_social->archivo_id =$archivo1->id; 
                        $mi_evento_social->update();
                        $j++;
                        
                    }else{
                        // \Log::info("Archivo no se modifico :".$mi_evento_social);
                        $mi_evento_social->archivo_id =$data->archivo_id;
                        $mi_evento_social->update();
                        // \Log::info("Dato Actualizado :".$mi_evento_social);
                    }
                }else{
                    
                    $jsonData1 = json_encode($data, JSON_PRETTY_PRINT);
                    
                    $registro_evento_social = new TempCvExpEventoSocial;
                    $registro_evento_social->info_validacion_id = $info_validacion->id;
                    $registro_evento_social->tipo_actividad = $data->tipo_actividad;
                    $registro_evento_social->tipo_participacion = "";
                    $registro_evento_social->fecha = "12/12/2023";
                    $registro_evento_social->asesor_tesis = $data->asesor_tesis;
                    $registro_evento_social->proyecto_investigacion = $data->proyecto_investigacion;
                    $registro_evento_social->produccion_cientifica = $data->produccion_cientifica;
                    $registro_evento_social->registro_propiedad_intelectual = $data->registro_propiedad_intelectual;
                    $registro_evento_social->patente_producto = $data->patente_producto;
                    

                       //PRIMER NIVEL
                    $registro_evento_social->linea_investigacion = $data->linea_investigacion;
                    $registro_evento_social->docente_investigador = $data->docente_investigador;
                    $registro_evento_social->docente_renacyt = $data->docente_renacyt;
                    $registro_evento_social->codigo_registro = $data->codigo_registro;
                    $registro_evento_social->nivel = $data->nivel;
                    \Log::info("Data para crear".$registro_evento_social);
                        //ASESOR TESIS
                    $registro_evento_social->universidad = $data->universidad;
                    $registro_evento_social->titulo = $data->titulo;
                    $registro_evento_social->tesista = $data->tesista;
                    $registro_evento_social->linea_academica_profesional = $data->linea_academica_profesional;
                    $registro_evento_social->tipo_programa = $data->tipo_programa;
                    $registro_evento_social->fecha_aceptacion = $data->fecha_aceptacion;
                    
                      //PROYECTO DE INVESTIGACION CIENTIFICA
                    $registro_evento_social->area_investigacion = $data->area_investigacion;
                    $registro_evento_social->investigador_principal = $data->investigador_principal;
                    $registro_evento_social->otros_investigador = $data->otros_investigador;
                    $registro_evento_social->entidad_financia = $data->entidad_financia;
                    $registro_evento_social->fecha_inicio = $data->fecha_inicio;
                    $registro_evento_social->fecha_fin = $data->fecha_fin;

                     //PRODUCCION CIENTIFICA
                     $registro_evento_social->tipo_produccion =  $data->tipo_produccion;
                     $registro_evento_social->primer_autor_editor =  $data->primer_autor_editor;
                     $registro_evento_social->fecha_publicacion =  $data->fecha_publicacion;
                     $registro_evento_social->editorial =  $data->editorial;

                     // REGISTRO DE DERECHO DE PROPIEDAD
                     $registro_evento_social->titulo_propiedad_intelectual =  $data->titulo_propiedad_intelectual;
                     $registro_evento_social->pais_registro =  $data->pais_registro;

                      //PATENTES
                    $registro_evento_social->tipo_desarrollo =  $data->tipo_desarrollo;
                    $registro_evento_social->denominacion  = $data->denominacion;

                                        
                   if ($data->update_file && $form_documentos[$j]) {
                   
                        $tipo_documento_legajo = TipoDocumentoLegajo::find(12);
                        $name = $this->getNombreArchivo($tipo_documento_legajo->nombre, "CV_EVENTO_SOCIAL_".$data->tipo_actividad, $info_validacion->persona_id);
                        $persona = Persona::find($info_validacion->persona_id);
                        $form_documentos[$j]->move(\Storage::path($persona->path), $name);
                       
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
                       
                        $registro_evento_social->archivo_id = $archivo->id;
                        \Log::info("Listoss para crear".$registro_evento_social);
                        $registro_evento_social->save();
                      
                        $j++;
                    }               
                } 
            }   
            \DB::commit();
            // $info_evento_social = TempInfoCv::select('temp_cv_exp_evento_sociales.*')
            //     ->join('temp_cv_exp_evento_sociales', 'temp_cv_exp_evento_sociales.temp_info_cv_id', '=', 'temp_info_cvs.id')     
            //     ->where('temp_info_cvs.info_validacion_id', $info_validacion->validacion_id)
            //     ->orderBy('temp_cv_exp_evento_sociales.id', 'ASC')
            //     ->get();
            $info_evento_social = TempCvExpEventoSocial::where('info_validacion_id',$info_validacion->id)->get();
         
            $msg = "Datos de Estudios actualizados exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg,'lista_evento_social'=>$info_evento_social]);

        }catch(\Exception $e){

        }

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

    public function eliminarActividad(Request $request, TempCvExpEventoSocial $actividad)
    {
        \Log::info("Ingrese a Actividad".$actividad);
      
        if ($actividad->delete()) {
            $msg = 'Registro eliminado con éxito';
       } else {
            $msg = 'No se pudo eliminar la Actividad';
       }
       $info_validacion = Persona::select('info_validaciones.*','personas.id as persona_id')
       ->join('validaciones', 'validaciones.persona_id', 'personas.id')
       ->join('info_validaciones', 'info_validaciones.validacion_id', 'validaciones.id')
       ->where('validaciones.formulario_validacion_tipo_id','=',2)
       ->where('personas.correo_institucional', auth()->user()->email)
       ->where('tipo_validacion_id',15)->first();
       $listaSocial= TempCvExpEventoSocial::where('info_validacion_id',$info_validacion->id)->get();

         //$msg = "Documento eliminado exitosamente!";
       return response()->json(['status' => true, 'mensaje' => $msg,'listaSocial'=>$listaSocial]);

    }
    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TempCvExpEventoSocial  $tempCvExpEventoSocial
     * @return \Illuminate\Http\Response
     */
    public function show(TempCvExpEventoSocial $tempCvExpEventoSocial)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TempCvExpEventoSocial  $tempCvExpEventoSocial
     * @return \Illuminate\Http\Response
     */
    public function edit(TempCvExpEventoSocial $tempCvExpEventoSocial)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateTempCvExpEventoSocialRequest  $request
     * @param  \App\Models\TempCvExpEventoSocial  $tempCvExpEventoSocial
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateTempCvExpEventoSocialRequest $request, TempCvExpEventoSocial $tempCvExpEventoSocial)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TempCvExpEventoSocial  $tempCvExpEventoSocial
     * @return \Illuminate\Http\Response
     */
    public function destroy(TempCvExpEventoSocial $tempCvExpEventoSocial)
    {
        //
    }
}
