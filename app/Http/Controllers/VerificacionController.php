<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Verificacion;
use App\Models\RolInformacionDocumentoLegajo;
use App\Models\DocumentoIdentidad;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class VerificacionController extends Controller
{
    public function index(Request $request)
    {
        if(!$request->has('page')){
            return Inertia::render('Control/Verificaciones/Listar');
          }
      
          $query = Verificacion::where('id', 'like', '%' . $request->filter . '%')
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
        $verificacion = null;
        return Inertia::render('Control/Verificaciones/NuevoMostrar', compact('verificacion'));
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
        $verificacion = new Verificacion;
        $verificacion->fecha_hora = $request->fecha . ' ' . $request->hora;
        $verificacion->estado = $request->estado;
        //$verificacion->user_id = \Auth::id();
        $verificacion->informacion_rol_id = $request->informacion_rol_id;
        if ($verificacion->save()) {
            $result = ['successMessage' => 'Verificación creado con éxito'];
        } else {
        $result = ['errorMessage' => 'No se pudo registrar la verificación'];
        }
        return redirect()->route('control.verificaciones.index')->with($result);
        
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Verificacion  $verificacion
     * @return \Illuminate\Http\Response
     */
    public function show($verificacion)
    {
        $verificacion = Verificacion::with('informacion_rol:id,rol_informacion_documento_legajo_id')->where('id', $verificacion)->first();
        $numero_documento = null;
        $info_rol = array();
        if($verificacion->informacion_rol && $verificacion->informacion_rol->rol_informacion_documento_legajo_id){
            $rol_informacion_documento_legajo = RolInformacionDocumentoLegajo::with('persona')->where('id', $verificacion->informacion_rol->rol_informacion_documento_legajo_id)->first();
            if($rol_informacion_documento_legajo->persona && $rol_informacion_documento_legajo->persona->id){
                $documento_identidad = DocumentoIdentidad::select('id', 'persona_id', 'numero_documento')->where('persona_id', $rol_informacion_documento_legajo->persona->id)->orderBy('tipo_documento_id')->first();
                if($documento_identidad && $documento_identidad->numero_documento){
                    $numero_documento = $documento_identidad->numero_documento;
                }
                $info_rol[0]['value'] = $verificacion->informacion_rol_id;
                $info_rol[0]['text'] = $rol_informacion_documento_legajo->categoria_trabajador->nombre . " - " . 
                                                $rol_informacion_documento_legajo->dependencia->nombre; 
            }
        }
        
        return Inertia::render('Control/Verificaciones/NuevoMostrar', compact('verificacion', 'numero_documento', 'info_rol'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Verificacion  $verificacion
     * @return \Illuminate\Http\Response
     */
    public function edit(Verificacion $verificacion)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Models\Verificacion  $verificacion
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Verificacion $verificacione)
    {
        $verificacione->fecha_hora = $request->fecha . ' ' . $request->hora;
        $verificacione->estado = $request->estado;
        //$verificacione->user_id = \Auth::id();
        $verificacione->informacion_rol_id = $request->informacion_rol_id;
        if ($verificacione->update()) {
        $result = ['successMessage' => 'Actualizado con éxito'];
        } else {
        $result = ['errorMessage' => 'No se pudo actualizar'];
        }

        return redirect()->route('control.verificaciones.index')->with($result);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Verificacion  $verificacion
     * @return \Illuminate\Http\Response
     */
    public function destroy(Verificacion $verificacione)
    {
        if ($verificacione->delete()) {
            $result = ['successMessage' => 'Verificación eliminada con éxito'];
          } else {
            $result = ['errorMessage' => 'No se pudo eliminar la Verificación'];
          }
      
          return redirect()->back()->with($result);
    }

    public function restore($id) 
    {                   
        try {
        $verificacion = Verificacion::withTrashed()->findOrFail($id);
        $verificacion->restore();
        $result = ['successMessage' => 'Verificación restaurada con éxito'];
        }
        catch(\Exception $e) {
        $result = ['errorMessage' => 'No se pudo restaurar la Verificación'];
        \Log::warning('VerificacionesController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
        }        

        return redirect()->back()->with($result);
    }
}
