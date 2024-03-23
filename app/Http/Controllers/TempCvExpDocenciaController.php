<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTempCvExpDocenciaRequest;
use App\Http\Requests\UpdateTempCvExpDocenciaRequest;
use App\Models\TempCvExpDocencia;
use Illuminate\Http\UploadedFile;
use Illuminate\Http\Request;
use App\Models\Persona;
use App\Models\TempInfoCv;
use App\Models\Archivo;
use App\Models\TipoDocumentoLegajo;
use App\Models\DocumentoLegajo;
use Illuminate\Http\File;
use Inertia\Inertia;

class TempCvExpDocenciaController extends Controller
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
     * @param  \App\Http\Requests\StoreTempCvExpDocenciaRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // $this->validate($request, [
        //     'educacion' => 'required',         
        // ]);

        $info_validacion = Persona::select('info_validaciones.*','personas.id as persona_id')
        ->join('validaciones', 'validaciones.persona_id', 'personas.id')
        ->join('info_validaciones', 'info_validaciones.validacion_id', 'validaciones.id')
        ->where('validaciones.formulario_validacion_tipo_id','=',2)
        ->where('personas.correo_institucional', auth()->user()->email)
        ->where('tipo_validacion_id',11)->first();

        
        // $info_validacion = Persona::select('info_validaciones.*','personas.id as persona_id')
        // ->join('validaciones', 'validaciones.persona_id', 'personas.id')
        // ->join('info_validaciones', 'info_validaciones.validacion_id', 'validaciones.id')
        // ->where('personas.correo_institucional', auth()->user()->email)->get()
        // ->where('tipo_validacion_id',9)->first();
        //  $info_info_cv = TempInfoCv::where('info_validacion_id',$info_validacion->validacion_id)->first();
  
        $newData = $request->all();
        $form_experiencia = json_decode($newData['experiencia']);
        $form_documentos = $request->file('documentos');
        
        try {
            \DB::beginTransaction();
            $lista_estudios = [];      
            $j = 0;
            if($form_experiencia[0]->id == null){
                foreach($form_experiencia as $data){            
                     $registro_experiencia = new TempCvExpDocencia;
                     $registro_experiencia->info_validacion_id = $info_validacion->id;
                     $registro_experiencia->institucion = $data->institucion;
                     $registro_experiencia->regimen_dedicacion = $data->regimen_dedicacion;
                     $registro_experiencia->categoria_docente = $data->categoria_docente;
                     $registro_experiencia->fecha_inicio = $data->fecha_inicio;
                     $registro_experiencia->fecha_fin = $data->fecha_fin;
                     
                     if ($form_documentos[$j]) {
                        $tipo_documento_legajo = TipoDocumentoLegajo::find(12);
                        //Nombre del Documento
                        // $nombreDocumento = $form_documentos[$j]->getClientOriginalName();
                        $name = $this->getNombreArchivo($tipo_documento_legajo->nombre, "CV_EXPERIENCIA_".$data->regimen_dedicacion, $info_validacion->persona_id);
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

                        $registro_experiencia->archivo_id = $archivo->id;
                        $registro_experiencia->save();
                        $lista_estudios[] =$registro_experiencia;
                        $j++;
                     }
                }
            }
            \DB::commit();
            $msg = "Datos de estudios registrados exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg,'listaExperiencia'=>$lista_estudios]);

        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('TempCvEstudioController@store, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
            $msg = "No se pudo registrar los Datos los Estudios.";
            return response()->json(['status' => false, 'mensaje' => $msg, 'persona_id' => null]);
        }
    }

    public function actualizarExperienciaDocente(Request $request, TempCvExpDocencia $cvexpdocente)
    {
       
        $newData = $request->all();
        $form_experiencia= json_decode($newData['experiencia']);
        $form_documentos = $request->file('documentos');


        $info_validacion = Persona::select('info_validaciones.*','personas.id as persona_id')
        ->join('validaciones', 'validaciones.persona_id', 'personas.id')
        ->join('info_validaciones', 'info_validaciones.validacion_id', 'validaciones.id')
        ->where('validaciones.formulario_validacion_tipo_id','=',2)
        ->where('personas.correo_institucional', auth()->user()->email)
        ->where('tipo_validacion_id',11)->first();
    
        try{
            $j = 0;
            \DB::beginTransaction();
            foreach($form_experiencia as $data){   
                if($data->id!==null){
                    $mi_estudio = TempCvExpDocencia::find($data->id);
                    $mi_estudio->institucion = $data->institucion;
                    $mi_estudio->regimen_dedicacion = $data->regimen_dedicacion;
                    $mi_estudio->categoria_docente = $data->categoria_docente;
                    $mi_estudio->fecha_inicio = $data->fecha_inicio;
                    $mi_estudio->fecha_fin = $data->fecha_fin;
                    if($data->update_file){

                        $tipo_documento_legajo1 = TipoDocumentoLegajo::find(12);
                        $name1 = $this->getNombreArchivo($tipo_documento_legajo1->nombre, "CV_EXPERIENCIA_".$data->regimen_dedicacion, $info_validacion->persona_id);
                        $persona1 = Persona::find($info_validacion->persona_id);
                        // $nombreDocumento = $form_documentos[$j]->getClientOriginalName();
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

                        $mi_estudio->archivo_id =$archivo1->id; 
                        $mi_estudio->update();
                        $j++;
                        
                    }else{
                        \Log::info("Archivo no se modifico :".$mi_estudio);
                        $mi_estudio->archivo_id =$data->archivo_id;
                        $mi_estudio->update();
                        // \Log::info("Dato Actualizado :".$mi_estudio);
                    }
                }else{
                    
                    $jsonData1 = json_encode($data, JSON_PRETTY_PRINT);
                    $registro_educacion = new TempCvExpDocencia;
                    $registro_educacion->info_validacion_id = $info_validacion->id;
                    $registro_educacion->institucion = $data->institucion;
                    $registro_educacion->regimen_dedicacion = $data->regimen_dedicacion;
                    $registro_educacion->categoria_docente = $data->categoria_docente;
                    $registro_educacion->fecha_inicio = $data->fecha_inicio;
                    $registro_educacion->fecha_fin = $data->fecha_fin;
                    
                   if ($data->update_file && $form_documentos[$j]) {
                   
                        $tipo_documento_legajo = TipoDocumentoLegajo::find(12);
                        $name = $this->getNombreArchivo($tipo_documento_legajo->nombre, "CV_EXPERIENCIA_".$data->regimen_dedicacion, $info_validacion->persona_id);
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
                       
                        $registro_educacion->archivo_id = $archivo->id;
                        $registro_educacion->save();
                      
                        $j++;
                    }               
                } 
            }   
            \DB::commit();
            $lista_estudios = TempCvExpDocencia::where('info_validacion_id',$info_validacion->id)->get();
            // $lista_estudios = TempInfoCv::select('temp_cv_exp_docencias.*')
            //     ->join('temp_cv_exp_docencias', 'temp_cv_exp_docencias.temp_info_cv_id', '=', 'temp_info_cvs.id')     
            //     ->where('temp_info_cvs.info_validacion_id', $info_validacion->validacion_id)
            //     ->orderBy('temp_cv_exp_docencias.id', 'ASC')
            //     ->get();
            
            $msg = "Datos de Experiencia Docente actualizados exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg,'listaExperiencia'=>$lista_estudios]);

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
    public function eliminarExperiencia(Request $request, TempCvExpDocencia $experiencia)
    {
        \Log::info("Ingrese a experiencia");
      
        if ($experiencia->delete()) {
            $msg = 'Registro eliminado con éxito';
       } else {
            $msg = 'No se pudo eliminar la Experiencia';
       }
       $info_validacion = Persona::select('info_validaciones.*','personas.id as persona_id')
       ->join('validaciones', 'validaciones.persona_id', 'personas.id')
       ->join('info_validaciones', 'info_validaciones.validacion_id', 'validaciones.id')
       ->where('validaciones.formulario_validacion_tipo_id','=',2)
       ->where('personas.correo_institucional', auth()->user()->email)
       ->where('tipo_validacion_id',11)->first();
       $listaExperiencia = TempCvExpDocencia::where('info_validacion_id',$info_validacion->id)->get();

         //$msg = "Documento eliminado exitosamente!";
       return response()->json(['status' => true, 'mensaje' => $msg,'listaExperiencia'=>$listaExperiencia]);

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TempCvExpDocencia  $tempCvExpDocencia
     * @return \Illuminate\Http\Response
     */
    public function show(TempCvExpDocencia $tempCvExpDocencia)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TempCvExpDocencia  $tempCvExpDocencia
     * @return \Illuminate\Http\Response
     */
    public function edit(TempCvExpDocencia $tempCvExpDocencia)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateTempCvExpDocenciaRequest  $request
     * @param  \App\Models\TempCvExpDocencia  $tempCvExpDocencia
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateTempCvExpDocenciaRequest $request, TempCvExpDocencia $tempCvExpDocencia)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TempCvExpDocencia  $tempCvExpDocencia
     * @return \Illuminate\Http\Response
     */
    public function destroy(TempCvExpDocencia $tempCvExpDocencia)
    {
        //
    }
}
