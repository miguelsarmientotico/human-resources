<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTempCvExpPublicacionRequest;
use App\Http\Requests\UpdateTempCvExpPublicacionRequest;
use App\Models\TempCvExpPublicacion;
use Illuminate\Http\UploadedFile;
use Illuminate\Http\Request;
use App\Models\Persona;
use App\Models\TempInfoCv;
use App\Models\Archivo;
use App\Models\TipoDocumentoLegajo;
use App\Models\DocumentoLegajo;
use Illuminate\Http\File;
use Inertia\Inertia;

class TempCvExpPublicacionController extends Controller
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
     * @param  \App\Http\Requests\StoreTempCvExpPublicacionRequest  $request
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
        ->where('tipo_validacion_id',16)->first();
    
        $newData = $request->all();
        $form_publicacion = json_decode($newData['publicacion']);
        $form_documentos = $request->file('documentos');
        try {
            \DB::beginTransaction();
            $lista_estudios = [];      
            $j = 0;
            if($form_publicacion[0]->id == null){
                foreach($form_publicacion as $data){            
                    //  $jsonData = json_encode($data, JSON_PRETTY_PRINT);
                     $registro_publicacion = new TempCvExpPublicacion;
                     $registro_publicacion->info_validacion_id = $info_validacion->id;
                     $registro_publicacion->titulo = $data->titulo;
                     $registro_publicacion->co_autores = $data->co_autores;
                     $registro_publicacion->DOI_URL = $data->DOI_URL;
                     $registro_publicacion->tipo_publicacion = $data->tipo_publicacion;
                     $registro_publicacion->fecha = $data->fecha;
                     
                     if ($form_documentos[$j]) {
                        $tipo_documento_legajo = TipoDocumentoLegajo::find(12);
                        //Nombre del Documento
                        $nombreDocumento = $form_documentos[$j]->getClientOriginalName();
                        $name = $this->getNombreArchivo($tipo_documento_legajo->nombre, "CV_PUBLICACION_".$data->tipo_publicacion, $info_validacion->persona_id);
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

                        $registro_publicacion->archivo_id = $archivo->id;
                        $registro_publicacion->save();
                        $lista_estudios[] =$registro_publicacion;
                        $j++;
                     }
                }
            }
            \DB::commit();
            $msg = "Datos de Publicación registrados exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg,'listaPublicacion'=>$lista_estudios]);

        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('TempCvEstudioController@store, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
            $msg = "No se pudo registrar los Datos los Estudios.";
            return response()->json(['status' => false, 'mensaje' => $msg, 'persona_id' => null]);
        }

    }

    public function actualizarPublicacionDocente(Request $request, TempCvExpPublicacion $cvpublicacionesdocente)
    {
       
        $newData = $request->all();
        $form_publicacion = json_decode($newData['publicacion']);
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
        ->where('tipo_validacion_id',16)->first();
    
        try{
            $j = 0;
            \DB::beginTransaction();
            foreach($form_publicacion as $data){   
                if($data->id!==null){
                    $mi_publicacion = TempCvExpPublicacion::find($data->id);
                    $mi_publicacion->titulo = $data->titulo;
                    $mi_publicacion->co_autores =$data->co_autores;
                    $mi_publicacion->DOI_URL = $data->DOI_URL;
                    $mi_publicacion->tipo_publicacion =$data->tipo_publicacion;
                    $mi_publicacion->fecha =$data->fecha;
                    if($data->update_file){

                        $tipo_documento_legajo1 = TipoDocumentoLegajo::find(12);
                        $name1 = $this->getNombreArchivo($tipo_documento_legajo1->nombre, "CV_PUBLICACION_".$data->tipo_publicacion, $info_validacion->persona_id);
                        $persona1 = Persona::find($info_validacion->persona_id);
                        $nombreDocumento = $form_documentos[$j]->getClientOriginalName();
                        \Log::info("Archivo se modifico:".$nombreDocumento);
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

                        $mi_publicacion->archivo_id =$archivo1->id; 
                        $mi_publicacion->update();
                        $j++;
                        
                    }else{
                        // \Log::info("Archivo no se modifico :".$mi_publicacion);
                        $mi_publicacion->archivo_id =$data->archivo_id;
                        $mi_publicacion->update();
                        // \Log::info("Dato Actualizado :".$mi_publicacion);
                    }
                }else{
                    
                    $jsonData1 = json_encode($data, JSON_PRETTY_PRINT);
                    $registro_publicacion = new TempCvExpPublicacion;
                    $registro_publicacion->info_validacion_id = $info_validacion->id;
                    $registro_publicacion->titulo = $data->titulo;
                    $registro_publicacion->co_autores = $data->co_autores;
                    $registro_publicacion->DOI_URL = $data->DOI_URL;
                    $registro_publicacion->tipo_publicacion = $data->tipo_publicacion;
                    $registro_publicacion->fecha = $data->fecha;
                    
                   if ($data->update_file && $form_documentos[$j]) {
                   
                        $tipo_documento_legajo = TipoDocumentoLegajo::find(12);
                        $name = $this->getNombreArchivo($tipo_documento_legajo->nombre, "CV_PUBLICACION_".$data->tipo_publicacion, $info_validacion->persona_id);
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
                       
                        $registro_publicacion->archivo_id = $archivo->id;
                        // \Log::info("Listoss para crear".$registro_publicacion);
                        $registro_publicacion->save();
                      
                        $j++;
                    }               
                } 
            }   
            \DB::commit();
            $info_publicacion = TempCvExpPublicacion::where('info_validacion_id',$info_validacion->id)->get();
            // $info_publicacion = TempInfoCv::select('temp_cv_exp_publicaciones.*')
            // ->join('temp_cv_exp_publicaciones', 'temp_cv_exp_publicaciones.temp_info_cv_id', '=', 'temp_info_cvs.id')     
            // ->where('temp_info_cvs.info_validacion_id', $info_validacion->validacion_id)
            // ->orderBy('temp_cv_exp_publicaciones.id', 'ASC')
            // ->get();
         
            $msg = "Datos de Publicación actualizados exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg,'listaPublicacion'=>$info_publicacion]);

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

    public function eliminarPublicacion(Request $request, TempCvExpPublicacion $publicacion)
    {
        \Log::info("Ingrese a experiencia");
      
        if ($publicacion->delete()) {
            $msg = 'Registro eliminado con éxito';
       } else {
            $msg = 'No se pudo eliminar la Publicación';
       }
       $info_validacion = Persona::select('info_validaciones.*','personas.id as persona_id')
       ->join('validaciones', 'validaciones.persona_id', 'personas.id')
       ->join('info_validaciones', 'info_validaciones.validacion_id', 'validaciones.id')
       ->where('validaciones.formulario_validacion_tipo_id','=',2)
       ->where('personas.correo_institucional', auth()->user()->email)
       ->where('tipo_validacion_id',16)->first();
       $listaPublicacion = TempCvExpPublicacion::where('info_validacion_id',$info_validacion->id)->get();

         //$msg = "Documento eliminado exitosamente!";
       return response()->json(['status' => true, 'mensaje' => $msg,'listaPublicacion'=>$listaPublicacion]);

    }
    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TempCvExpPublicacion  $tempCvExpPublicacion
     * @return \Illuminate\Http\Response
     */
    public function show(TempCvExpPublicacion $tempCvExpPublicacion)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TempCvExpPublicacion  $tempCvExpPublicacion
     * @return \Illuminate\Http\Response
     */
    public function edit(TempCvExpPublicacion $tempCvExpPublicacion)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateTempCvExpPublicacionRequest  $request
     * @param  \App\Models\TempCvExpPublicacion  $tempCvExpPublicacion
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateTempCvExpPublicacionRequest $request, TempCvExpPublicacion $tempCvExpPublicacion)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TempCvExpPublicacion  $tempCvExpPublicacion
     * @return \Illuminate\Http\Response
     */
    public function destroy(TempCvExpPublicacion $tempCvExpPublicacion)
    {
        //
    }
}
