<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTempCvExpRegProfesionalRequest;
use App\Http\Requests\UpdateTempCvExpRegProfesionalRequest;
use App\Models\TempCvExpRegProfesional;
use Illuminate\Http\UploadedFile;
use Illuminate\Http\Request;
use App\Models\Persona;
use App\Models\TempInfoCv;
use App\Models\Archivo;
use App\Models\TipoDocumentoLegajo;
use App\Models\DocumentoLegajo;
use Illuminate\Http\File;
use Inertia\Inertia;


class TempCvExpRegProfesionalController extends Controller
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
     * @param  \App\Http\Requests\StoreTempCvExpRegProfesionalRequest  $request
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
        ->where('tipo_validacion_id',13)->first();
        // $info_validacion = Persona::select('info_validaciones.*','personas.id as persona_id')
        // ->join('validaciones', 'validaciones.persona_id', 'personas.id')
        // ->join('info_validaciones', 'info_validaciones.validacion_id', 'validaciones.id')
        // ->where('personas.correo_institucional', auth()->user()->email)->get()
        // ->where('tipo_validacion_id',9)->first();
        //  $info_info_cv = TempInfoCv::where('info_validacion_id',$info_validacion->validacion_id)->first();
    
        $newData = $request->all();
        $form_registro = json_decode($newData['registro']);
        $form_documentos = $request->file('documentos');
        try {
            \DB::beginTransaction();
            $lista_estudios = [];      
            $j = 0;
            if($form_registro[0]->id == null){
                foreach($form_registro as $data){            
                    //  $jsonData = json_encode($data, JSON_PRETTY_PRINT);
                     $registro_profesional = new TempCvExpRegProfesional;
                     $registro_profesional->info_validacion_id = $info_validacion->id;
                     $registro_profesional->organizacion = $data->organizacion;
                     $registro_profesional->nro_registro = $data->nro_registro;
                     $registro_profesional->estado = $data->estado;
                     $registro_profesional->colegio_profesional = $data->colegio_profesional;
                     $registro_profesional->codigo_colegio = $data->codigo_colegio;
                     
                     if ($form_documentos[$j]) {
                        $tipo_documento_legajo = TipoDocumentoLegajo::find(12);
                        //Nombre del Documento
                        $nombreDocumento = $form_documentos[$j]->getClientOriginalName();
                        $name = $this->getNombreArchivo($tipo_documento_legajo->nombre, "CV_REGISTRO_".$data->nro_registro, $info_validacion->persona_id);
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

                        $registro_profesional->archivo_id = $archivo->id;
                        $registro_profesional->save();
                        $lista_estudios[] =$registro_profesional;
                        $j++;
                     }
                }
            }
            \DB::commit();
            $msg = "Datos de Registro profesional exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg,'listaRegistro'=>$lista_estudios]);

        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('TempCvEstudioController@store, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
            $msg = "No se pudo registrar los Datos los Estudios.";
            return response()->json(['status' => false, 'mensaje' => $msg, 'persona_id' => null]);
        }

    }

    public function actualizarRegistroDocente(Request $request, TempCvExpRegProfesional $cvregistrodocente)
    {
       
        $newData = $request->all();
        $form_registro = json_decode($newData['registro']);
        $form_documentos = $request->file('documentos');

         $info_validacion = Persona::select('info_validaciones.*','personas.id as persona_id')
        ->join('validaciones', 'validaciones.persona_id', 'personas.id')
        ->join('info_validaciones', 'info_validaciones.validacion_id', 'validaciones.id')
        ->where('validaciones.formulario_validacion_tipo_id','=',2)
        ->where('personas.correo_institucional', auth()->user()->email)
        ->where('tipo_validacion_id',13)->first();
    
        try{
            $j = 0;
            \DB::beginTransaction();
            foreach($form_registro as $data){   
                if($data->id!==null){
                    $mi_registro = TempCvExpRegProfesional::find($data->id);
                    $mi_registro->organizacion = $data->organizacion;
                    $mi_registro->nro_registro =$data->nro_registro;
                    $mi_registro->estado = $data->estado;
                    $mi_registro->colegio_profesional = $data->colegio_profesional;
                    $mi_registro->codigo_colegio = $data->codigo_colegio;
                    if($data->update_file){

                        $tipo_documento_legajo1 = TipoDocumentoLegajo::find(12);
                        $name1 = $this->getNombreArchivo($tipo_documento_legajo1->nombre, "CV_REGISTRO_".$data->nro_registro, $info_validacion->persona_id);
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

                        $mi_registro->archivo_id =$archivo1->id; 
                        $mi_registro->update();
                        $j++;
                        
                    }else{
                        \Log::info("Archivo no se modifico :".$mi_registro);
                        $mi_registro->archivo_id =$data->archivo_id;
                        $mi_registro->update();
                        // \Log::info("Dato Actualizado :".$mi_registro);
                    }
                }else{
                    
                    $jsonData1 = json_encode($data, JSON_PRETTY_PRINT);
                    $registro_profesional = new TempCvExpRegProfesional;
                    $registro_profesional->info_validacion_id = $info_validacion->id;
                    $registro_profesional->organizacion = $data->organizacion;
                    $registro_profesional->nro_registro = $data->nro_registro;
                    $registro_profesional->estado = $data->estado;
                    
                   if ($data->update_file && $form_documentos[$j]) {
                   
                        $tipo_documento_legajo = TipoDocumentoLegajo::find(12);
                        $name = $this->getNombreArchivo($tipo_documento_legajo->nombre, "CV_REGISTRO_".$data->nro_registro, $info_validacion->persona_id);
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
                       
                        $registro_profesional->archivo_id = $archivo->id;
                        \Log::info("Listoss para crear".$registro_profesional);
                        $registro_profesional->save();
                      
                        $j++;
                    }               
                } 
            }   
            \DB::commit();
            // $info_registro = TempInfoCv::select('temp_cv_exp_reg_profesionales.*')
            //     ->join('temp_cv_exp_reg_profesionales', 'temp_cv_exp_reg_profesionales.temp_info_cv_id', '=', 'temp_info_cvs.id')     
            //     ->where('temp_info_cvs.info_validacion_id', $info_validacion->validacion_id)
            //     ->orderBy('temp_cv_exp_reg_profesionales.id', 'ASC')
            //     ->get();
            $info_registro = TempCvExpRegProfesional::where('info_validacion_id',$info_validacion->id)->get();
         
            $msg = "Datos de Registro actualizados exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg,'listaRegistro'=>$info_registro]);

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


    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TempCvExpRegProfesional  $tempCvExpRegProfesional
     * @return \Illuminate\Http\Response
     */
    public function show(TempCvExpRegProfesional $tempCvExpRegProfesional)
    {
        //
    }
    public function eliminarRegistro(Request $request, TempCvExpRegProfesional $docente)
    {
       \Log::info("Eliminado".$docente);
        if ($docente->delete()) {
            $msg = 'Registro eliminado con éxito';
       } else {
            $msg = 'No se pudo eliminar la Registro';
       }
       $info_validacion = Persona::select('info_validaciones.*','personas.id as persona_id')
       ->join('validaciones', 'validaciones.persona_id', 'personas.id')
       ->join('info_validaciones', 'info_validaciones.validacion_id', 'validaciones.id')
       ->where('validaciones.formulario_validacion_tipo_id','=',2)
       ->where('personas.correo_institucional', auth()->user()->email)
       ->where('tipo_validacion_id',13)->first();
       $listaEspecialidad = TempCvExpRegProfesional::where('info_validacion_id',$info_validacion->id)->get();

         //$msg = "Documento eliminado exitosamente!";
       return response()->json(['status' => true, 'mensaje' => $msg,'listaRegistro'=>$listaEspecialidad]);

    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TempCvExpRegProfesional  $tempCvExpRegProfesional
     * @return \Illuminate\Http\Response
     */
    public function edit(TempCvExpRegProfesional $tempCvExpRegProfesional)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateTempCvExpRegProfesionalRequest  $request
     * @param  \App\Models\TempCvExpRegProfesional  $tempCvExpRegProfesional
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateTempCvExpRegProfesionalRequest $request, TempCvExpRegProfesional $tempCvExpRegProfesional)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TempCvExpRegProfesional  $tempCvExpRegProfesional
     * @return \Illuminate\Http\Response
     */
    public function destroy(TempCvExpRegProfesional $tempCvExpRegProfesional)
    {
        //
    }
}
