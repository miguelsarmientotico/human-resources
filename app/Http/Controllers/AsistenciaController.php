<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAsistenciaRequest;
use App\Http\Requests\UpdateAsistenciaRequest;
use App\Models\Asistencia;
use App\Models\RolInformacionDocumentoLegajo;
use App\Models\DocumentoIdentidad;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AsistenciaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if(!$request->has('page')){
            return Inertia::render('Control/Asistencias/Listar');
          }
      
          $query = Asistencia::with('informacion_rol:id,rol_informacion_documento_legajo_id', 'informacion_rol.rol_informacion_documento_legajo:id,persona_id', 'informacion_rol.rol_informacion_documento_legajo.persona:id,nombres,apellido_paterno,apellido_materno')
            ->where('id', 'like', '%' . $request->filter . '%')
            ->orderBy('id', 'ASC');
      
          $sortby = $request->sortby;
      
          if ($sortby && !empty($sortby)) {                        
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
          }
          else {
            $query = $query->withTrashed();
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
        $asistencia = null;
        return Inertia::render('Control/Asistencias/NuevoMostrar', compact('asistencia'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreAsistenciaRequest  $request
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
        $asistencia = new Asistencia;
        $asistencia->hora_inicio = $request->hora_inicio;
        $asistencia->hora_fin = $request->hora_fin;
        $asistencia->fecha = $request->fecha;
        $asistencia->estado = $request->estado;
        $asistencia->user_id = \Auth::id();
        $asistencia->informacion_rol_id = $request->informacion_rol_id;
        \Log::info($asistencia);
        if ($asistencia->save()) {
            $result = ['successMessage' => 'Asistencia creado con éxito'];
        } else {
        $result = ['errorMessage' => 'No se pudo registrar la asistencia'];
        }
        return redirect()->route('control.asistencias.index')->with($result);
        
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Asistencia  $asistencia
     * @return \Illuminate\Http\Response
     */
    public function show($asistencia)
    {
        $asistencia = Asistencia::with('informacion_rol:id,rol_informacion_documento_legajo_id')->where('id', $asistencia)->first();
        $numero_documento = null;
        $info_rol = array();
        if($asistencia->informacion_rol && $asistencia->informacion_rol->rol_informacion_documento_legajo_id){
            $rol_informacion_documento_legajo = RolInformacionDocumentoLegajo::with('persona')->where('id', $asistencia->informacion_rol->rol_informacion_documento_legajo_id)->first();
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
        
        return Inertia::render('Control/Asistencias/NuevoMostrar', compact('asistencia', 'numero_documento', 'info_rol'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Asistencia  $asistencia
     * @return \Illuminate\Http\Response
     */
    public function edit(Asistencia $asistencia)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateAsistenciaRequest  $request
     * @param  \App\Models\Asistencia  $asistencia
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Asistencia $asistencia)
    {
        $asistencia->hora_inicio = $request->hora_inicio;
        $asistencia->hora_fin = $request->hora_fin;
        $asistencia->fecha = $request->fecha;
        $asistencia->estado = $request->estado;
        $asistencia->user_id = \Auth::id();
        $asistencia->informacion_rol_id = $request->informacion_rol_id;

        if ($asistencia->update()) {
        $result = ['successMessage' => 'Actualizado con éxito'];
        } else {
        $result = ['errorMessage' => 'No se pudo actualizar'];
        }

        return redirect()->route('control.asistencias.index')->with($result);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Asistencia  $asistencia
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
}
