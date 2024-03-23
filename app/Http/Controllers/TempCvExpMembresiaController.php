<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTempCvExpMembresiaRequest;
use App\Http\Requests\UpdateTempCvExpMembresiaRequest;
use App\Models\TempCvExpMembresia;
use Illuminate\Http\UploadedFile;
use Illuminate\Http\Request;
use App\Models\Persona;
use App\Models\TempInfoCv;
use App\Models\Archivo;
use App\Models\TipoDocumentoLegajo;
use App\Models\DocumentoLegajo;
use Illuminate\Http\File;
use Inertia\Inertia;

class TempCvExpMembresiaController extends Controller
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
     * @param  \App\Http\Requests\StoreTempCvExpMembresiaRequest  $request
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
        ->where('tipo_validacion_id',19)->first();
    
        $newData = $request->all();
        $form_membresia = json_decode($newData['membresia']);
        $form_documentos = $request->file('documentos');
        try {
            \DB::beginTransaction();
            $lista_estudios = [];      
            $j = 0;
            if($form_membresia[0]->id == null){
                foreach($form_membresia as $data){            
                    //  $jsonData = json_encode($data, JSON_PRETTY_PRINT);
                     $registro_membresia = new TempCvExpMembresia;
                     $registro_membresia->info_validacion_id = $info_validacion->id;
                     $registro_membresia->organizacion = $data->organizacion;
                     $registro_membresia->pais = $data->pais;
                     $registro_membresia->estado = $data->estado;
                     $registro_membresia->codigo_afiliacion = $data->codigo_afiliacion;
                     $registro_membresia->anio_suscripcion = $data->anio_suscripcion;
                     
                     if ($form_documentos[$j]) {
                        $tipo_documento_legajo = TipoDocumentoLegajo::find(12);
                        //Nombre del Documento
                        $nombreDocumento = $form_documentos[$j]->getClientOriginalName();
                        $name = $this->getNombreArchivo($tipo_documento_legajo->nombre, "CV_MEMBRESIA_".$data->organizacion, $info_validacion->persona_id);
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

                        $registro_membresia->archivo_id = $archivo->id;
                        $registro_membresia->save();
                        $lista_estudios[] =$registro_membresia;
                        $j++;
                     }
                }
            }
            \DB::commit();
            $msg = "Datos de Membresia registrados exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg,'listaMembresia'=>$lista_estudios]);

        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::warning('TempCvEstudioController@store, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
            $msg = "No se pudo registrar los Datos los Estudios.";
            return response()->json(['status' => false, 'mensaje' => $msg, 'persona_id' => null]);
        }

    }

    public function actualizarMembresiaDocente(Request $request, TempCvExpMembresia $cvmembresiadocente)
    {
       
        $newData = $request->all();
        $form_educacion = json_decode($newData['membresia']);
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
        ->where('tipo_validacion_id',19)->first();
    
        try{
            $j = 0;
            \DB::beginTransaction();
            foreach($form_educacion as $data){   
                if($data->id!==null){
                    $mi_membresia = TempCvExpMembresia::find($data->id);
                    $mi_membresia->organizacion = $data->organizacion;
                    $mi_membresia->pais =$data->pais;
                    $mi_membresia->estado = $data->estado;
                    $mi_membresia->codigo_afiliacion = $data->codigo_afiliacion;
                    $mi_membresia->anio_suscripcion = $data->anio_suscripcion;
                    if($data->update_file){

                        $tipo_documento_legajo1 = TipoDocumentoLegajo::find(12);
                        $name1 = $this->getNombreArchivo($tipo_documento_legajo1->nombre, "CV_MEMBRESIA_".$data->organizacion, $info_validacion->persona_id);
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

                        $mi_membresia->archivo_id =$archivo1->id; 
                        $mi_membresia->update();
                        $j++;
                        
                    }else{
                        $mi_membresia->archivo_id =$data->archivo_id;
                        $mi_membresia->update();
                        // \Log::info("Dato Actualizado :".$mi_membresia);
                    }
                }else{
                    
                    $jsonData1 = json_encode($data, JSON_PRETTY_PRINT);
                    $registro_membresia = new TempCvExpMembresia;
                    $registro_membresia->info_validacion_id = $info_validacion->id;
                    $registro_membresia->organizacion = $data->organizacion;
                    $registro_membresia->pais = $data->pais;
                    $registro_membresia->estado = $data->estado;
                    $registro_membresia->codigo_afiliacion = $data->codigo_afiliacion;
                    $registro_membresia->anio_suscripcion = $data->anio_suscripcion;              
                   
                   if ($data->update_file && $form_documentos[$j]) {
                    
                        $tipo_documento_legajo = TipoDocumentoLegajo::find(12);
                        $name = $this->getNombreArchivo($tipo_documento_legajo->nombre, "CV_MEMBRESIA_".$data->organizacion, $info_validacion->persona_id);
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
                        
                        $registro_membresia->archivo_id = $archivo->id;
                        \Log::info("aqui estoy bien".$registro_membresia);
                        $registro_membresia->save();
                        
                        $j++;
                    }               
                } 
            }   
            \DB::commit();
            $info_menbresia = TempCvExpMembresia::where('info_validacion_id',$info_validacion->id)->get();
   
         
            $msg = "Datos de Menbresia actualizados exitosamente!";
            return response()->json(['status' => true, 'mensaje' => $msg,'listaMembresia'=>$info_menbresia]);

        }catch(\Exception $e){
            \DB::rollBack();
            \Log::warning('actualizarMembresiaDocente, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
            $msg = "No se pudo registrar los Datos los Estudios.";
            return response()->json(['status' => false, 'mensaje' => $msg, 'persona_id' => null]);
        }

    }
    public function eliminarMembresia(Request $request, TempCvExpMembresia $membresia)
    {
        \Log::info("Ingrese a experiencia");
      
        if ($membresia->delete()) {
            $msg = 'Registro eliminado con éxito';
       } else {
            $msg = 'No se pudo eliminar la Experiencia';
       }
       $info_validacion = Persona::select('info_validaciones.*','personas.id as persona_id')
       ->join('validaciones', 'validaciones.persona_id', 'personas.id')
       ->join('info_validaciones', 'info_validaciones.validacion_id', 'validaciones.id')
       ->where('validaciones.formulario_validacion_tipo_id','=',2)
       ->where('personas.correo_institucional', auth()->user()->email)
       ->where('tipo_validacion_id',19)->first();
       $listaMembresia = TempCvExpMembresia::where('info_validacion_id',$info_validacion->id)->get();

         //$msg = "Documento eliminado exitosamente!";
       return response()->json(['status' => true, 'mensaje' => $msg,'listaMembresia'=>$listaMembresia]);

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
     * @param  \App\Models\TempCvExpMembresia  $tempCvExpMembresia
     * @return \Illuminate\Http\Response
     */
    public function show(TempCvExpMembresia $tempCvExpMembresia)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TempCvExpMembresia  $tempCvExpMembresia
     * @return \Illuminate\Http\Response
     */
    public function edit(TempCvExpMembresia $tempCvExpMembresia)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateTempCvExpMembresiaRequest  $request
     * @param  \App\Models\TempCvExpMembresia  $tempCvExpMembresia
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateTempCvExpMembresiaRequest $request, TempCvExpMembresia $tempCvExpMembresia)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TempCvExpMembresia  $tempCvExpMembresia
     * @return \Illuminate\Http\Response
     */
    public function destroy(TempCvExpMembresia $tempCvExpMembresia)
    {
        //
    }
}
