<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\Biometrico;
use App\Models\BiometricoTemp;
use App\Models\Asistencia;
use App\Models\DocumentoIdentidad;
use App\Models\InformacionRol;
use App\Models\ConfiguracionControl;

class BiometricoTempController extends Controller
{
    public function index(Request $request)
    {
        if(!$request->has('page')){
            $configuracion = ConfiguracionControl::first();
            return Inertia::render('Control/Biometricos/Listar', compact('configuracion'));
          }
      
          $query = BiometricoTemp::with('biometrico', 'tipo_trabajador', 'documento.persona')->where('id', 'like', '%' . $request->filter . '%')
            ->orderBy('id', 'ASC');
      
          $sortby = $request->sortby;
      
          if ($sortby && !empty($sortby)) {                        
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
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
        $biometrico = null;
        return Inertia::render('Control/Biometricos/NuevoMostrar', compact('biometrico'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {   
        $request->validate([
            'numero_documento' => 'required|min:8',
            'hora' => 'required',
            'fecha' => 'required',
        ]);
        $biometricoTemp = new BiometricoTemp;
        $biometricoTemp->numero_documento = $request->numero_documento;
        $biometricoTemp->fecha_hora = $request->fecha . ' ' . $request->hora;
        $biometricoTemp->tipo = 4;//$request->tipo;
        $biometricoTemp->user_id = \Auth::id();
        $biometricoTemp->motivo_cambio = $request->motivo_cambio;
        $biometricoTemp->tipo_trabajador_id = $request->tipo_trabajador_id;
        $biometrico = Biometrico::where('nombre', $request->nombre_biometrico)->first();
        if(!$biometrico){
            $biometrico = new Biometrico();
            $biometrico->nombre = $request->nombre_biometrico;
            $biometrico->save();
        }
        $biometricoTemp->biometrico_id = $biometrico->id;
        if ($biometricoTemp->save()) {
            $result = ['successMessage' => 'Biometrico creado con éxito'];
        } else {
        $result = ['errorMessage' => 'No se pudo registrar la biometrico'];
        }
        return redirect()->route('control.biometricos.index')->with($result);
        
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\BiometricoTemp  $biometrico
     * @return \Illuminate\Http\Response
     */
    public function show($biometrico)
    {
        $biometrico = BiometricoTemp::with('biometrico')->where('id', $biometrico)->first();
        
        return Inertia::render('Control/Biometricos/NuevoMostrar', compact('biometrico'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\BiometricoTemp  $biometrico
     * @return \Illuminate\Http\Response
     */
    public function edit(BiometricoTemp $biometrico)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Models\BiometricoTemp  $biometrico
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, BiometricoTemp $biometrico)
    {
        $request->validate([
            'numero_documento' => 'required|min:8',
            'hora' => 'required',
            'fecha' => 'required',
            'tipo' => 'required',
            'motivo_cambio' => 'min:10|max:255'
        ]);

        $biometricoTemp = $biometrico;
        $biometricoTemp->numero_documento;
        $biometricoTemp->fecha_hora = $request->fecha . ' ' . $request->hora;
        $biometricoTemp->tipo = $request->tipo;
        $biometricoTemp->user_id = \Auth::id();
        $biometricoTemp->motivo_cambio = $request->motivo_cambio;
        $biometricoTemp->tipo_trabajador_id = $request->tipo_trabajador_id;
        $biometrico = null;
        $biometrico = Biometrico::where('nombre', $request->nombre_biometrico)->first();
        if(!$biometrico){
            $biometrico = new Biometrico();
            $biometrico->nombre = $request->nombre_biometrico;
            $biometrico->save();
        }
        $biometricoTemp->biometrico_id = $biometrico->id;
        
        if ($biometricoTemp->update()) {
        $result = ['successMessage' => 'Actualizado con éxito'];
        } else {
        $result = ['errorMessage' => 'No se pudo actualizar'];
        }

        return redirect()->route('control.biometricos.manual')->with($result);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\BiometricoTemp  $biometrico
     * @return \Illuminate\Http\Response
     */
    public function destroy(BiometricoTemp $biometrico)
    {
        if ($biometrico->delete()) {
            $result = ['successMessage' => 'Biometrico eliminada con éxito'];
          } else {
            $result = ['errorMessage' => 'No se pudo eliminar la Biometrico'];
          }
      
          return redirect()->back()->with($result);
    }

    public function restore($id) 
    {                   
        try {
        $biometrico = BiometricoTemp::withTrashed()->findOrFail($id);
        $biometrico->restore();
        $result = ['successMessage' => 'Biometrico restaurada con éxito'];
        }
        catch(\Exception $e) {
        $result = ['errorMessage' => 'No se pudo restaurar la Biometrico'];
        \Log::warning('BiometricoTempController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
        }        

        return redirect()->back()->with($result);
    }

    public function uploadBiometricoTemp(Request $request)
    {
        try {
            DB::beginTransaction();
            $txt_file = fopen($request->archivo,'r');
            $a = 0;
            $result = null;
            $biometrico = Biometrico::where('nombre', $request->nombre_archivo)->first();
            if(!$biometrico){
                $biometrico = new Biometrico();
                $biometrico->nombre = $request->nombre_archivo;
                $biometrico->save();
            }
            while ($line = fgets($txt_file)) {
                $a++;
                $rows = preg_split("/\t+/", $line);
                //$rows = explode(',', $line);
                if(count($rows) > 2){
                    $registro_biometrico = new BiometricoTemp;
                    $registro_biometrico->numero_documento = $rows[0];
                    $registro_biometrico->fecha_hora = $rows[1];
                    $registro_biometrico->tipo = $rows[2];
                    $registro_biometrico->user_id = \Auth::id();
                    $registro_biometrico->tipo_trabajador_id = $request->tipo_trabajador_id;
                    $registro_biometrico->biometrico_id = $biometrico->id;
                    $registro_biometrico->motivo_cambio = null;
                    $registro_biometrico->save();
                }
                else{
                    $result = ['errorMessage' => 'Se ha producido un error en la linea '.$a, 'error' => true];
                    break;
                }
            }
            fclose($txt_file);
            
            if($result == null){
                DB::commit();
                $result = ['successMessage' => 'Datos subidos con éxito'];
            } else {
                DB::rollBack();
            }
            if($a == 0){
                DB::commit();
                $result = ['errorMessage' => 'No se encontró registros en el archivo.', 'error' => true];
            } 
            
            return redirect()->route('control.biometricos.index')->with($result);
        } catch (\Exception $e) {   
            DB::rollBack();         
            $result = ['errorMessage' => 'Se ha producido un error, vuelve a intentarlo más tarde', 'error' => true];
            \Log::error('BiometricoTempController@uploadBiometricoTemp, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine()); 
            return redirect()->route('control.biometricos.index')->with($result);          
        }
    }

    public function procesar(Request $request)
    {
        try {
            DB::beginTransaction();
            $registros_biometricos = BiometricoTemp::get();
            foreach ($registros_biometricos as $key => $registro) {
                $fecha = substr($registro->fecha_hora, 0, 10);
                $hora = strtotime(substr($registro->fecha_hora, 11));
                $documento_identidad = DocumentoIdentidad::with('persona')->where('numero_documento', $registro->numero_documento)->first();
                if($documento_identidad != null) {
                    $informacion_rol = InformacionRol::with('rol_informacion_documento_legajo.categoria_trabajador', 'rol_informacion_documento_legajo.dependencia')
                                                    ->whereHas('rol_informacion_documento_legajo', function($query) use($documento_identidad) {
                                                        $query->where('persona_id', $documento_identidad->persona->id);
                                                    })->first();
                    
                    if(!$informacion_rol){
                        //$asistencia->informacion_rol_id = $informacion_rol->id;    
                    }
                }
                $registro_mismo_dia = Asistencia::where('fecha', $fecha)
                                    ->where('informacion_rol_id', $informacion_rol->id)
                                    ->where('estado', '<>', 'Completa')
                                    ->latest()->first();
                if($registro_mismo_dia){
                    if(($hora - strtotime($registro_mismo_dia->hora_inicio)) > ($request->tiempo_procesarmiento * 60)){
                        if($registro_mismo_dia->hora_fin == null || strtotime($registro_mismo_dia->fecha_fin) < $hora){
                            $registro_mismo_dia->hora_fin = substr($registro->fecha_hora, 11);
                            $registro_mismo_dia->estado = "Completa";
                        }
                    }
                    $registro_mismo_dia->save();
                } else {
                    $asistencia = new Asistencia;
                    $asistencia->hora_inicio = substr($registro->fecha_hora, 11);
                    //$asistencia->hora_fin = $request->hora_fin;
                    $asistencia->fecha = $fecha;
                    $asistencia->estado = "Incompleta";
                    $asistencia->user_id = \Auth::id();
                    $asistencia->informacion_rol_id = 11671;
                    $documento_identidad = DocumentoIdentidad::with('persona')->where('numero_documento', $registro->numero_documento)->first();
                    if($documento_identidad != null) {
                        $informacion_rol = InformacionRol::with('rol_informacion_documento_legajo.categoria_trabajador', 'rol_informacion_documento_legajo.dependencia')
                                                        ->whereHas('rol_informacion_documento_legajo', function($query) use($documento_identidad) {
                                                            $query->where('persona_id', $documento_identidad->persona->id);
                                                        })->first();
                        
                        if($informacion_rol){
                            $asistencia->informacion_rol_id = $informacion_rol->id;    
                        }
                    }
                    $asistencia->save();
                }
                //$registro->delete();
            }
            DB::commit();
            $result = ['successMessage' => 'Datos procesados con éxito'];
            return redirect()->route('control.biometricos.index')->with($result);
        } catch (\Exception $e) {   
            DB::rollBack();         
            $result = ['errorMessage' => 'Se ha producido un error, vuelve a intentarlo más tarde', 'error' => true];
            \Log::error('BiometricoTempController@procesar, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
        }
    }
    
    public function manual(Request $request)
    {
        if(!$request->has('page')){
            return Inertia::render('Control/Biometricos/Manual');
          }
      
          $query = BiometricoTemp::with('tipo_trabajador', 'biometrico','documento.persona')->where('id', 'like', '%' . $request->filter . '%')
            ->orderBy('id', 'ASC');
      
          $sortby = $request->sortby;
      
          if ($sortby && !empty($sortby)) {                        
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
          }     
      
          return $query->paginate($request->size);
    }
}
