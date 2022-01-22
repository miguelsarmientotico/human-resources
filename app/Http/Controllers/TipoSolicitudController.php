<?php

namespace App\Http\Controllers;

use App\Http\Requests\TipoSolicitudStoreRequest;
use App\Http\Requests\TipoSolicitudUpdateRequest;
use Illuminate\Http\Request;
use App\Models\TipoSolicitud;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TipoSolicitudController extends Controller
{
    public function index(Request $request)
    {
        if(!$request->has('page')){
            return Inertia::render('Admin/TipoSolicitudes/Listar');
        }

        $query = TipoSolicitud::where('nombre', 'like', '%' . $request->filter . '%'); 
        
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

    public function show(TipoSolicitud $tipo_solicitud){
        //dd($tipo_solicitud);
        return Inertia::render('Admin/TipoSolicitudes/NuevoMostrar', compact('tipo_solicitud'));
    }

    public function create()
    {
        $tipo_solicitud = new TipoSolicitud();
        return Inertia::render('Admin/TipoSolicitudes/NuevoMostrar', compact('tipo_solicitud'));
    }

    public function store(TipoSolicitudStoreRequest $request)
    {
        $tipo_solicitud = new TipoSolicitud;
        $tipo_solicitud->nombre = $request->nombre;
        $tipo_solicitud->descripcion = $request->descripcion;

        if ($tipo_solicitud->save()) {
            $result = ['successMessage' => 'Tipo de solicitud creado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo crear el tipo de solicitud'];
        }

        return redirect()->route('admin.tipo_solicitudes.index')->with($result);  
    }

    public function update(TipoSolicitudUpdateRequest $request, TipoSolicitud $tipo_solicitud)
    {
        $tipo_solicitud->nombre = $request->nombre;
        $tipo_solicitud->descripcion = $request->descripcion;

        if ($tipo_solicitud->update()) {
            $result = ['successMessage' => 'Actualizado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo actualizar'];
        }

        return redirect()->route('admin.tipo_solicitudes.index')->with($result);
    }

    public function destroy(TipoSolicitud $tipo_solicitud){
        if ($tipo_solicitud->delete()) {
            $result = ['successMessage' => 'Tipo de solicitud eliminado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo eliminar el tipo de solicitud'];
        }

        return redirect()->back()->with($result);
    }

    public function restore($tipo_solicitud_id) 
    {                   
        try {
            $tipo_solicitud = TipoSolicitud::withTrashed()->findOrFail($tipo_solicitud_id);
            $tipo_solicitud->restore();
            $result = ['successMessage' => 'Tipo de solicitud restaurado con éxito'];
        }
        catch(\Exception $e) {
            $result = ['errorMessage' => 'No se pudo restaurar el tipo de solicitud'];
            \Log::warning('TipoSolicitudController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
        }        

        return redirect()->back()->with($result);
    }
}
