<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sede;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class SedeController extends Controller
{
    public function index(Request $request)
    {
        if(!$request->has('page')){
            return Inertia::render('Admin/Sedes/Listar');
        }

        $query = Sede::where('descripcion', 'like', '%' . $request->filter . '%'); 
        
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

    public function show(Sede $sede){
        return Inertia::render('Admin/Sedes/NuevoMostrar', compact('sede'));
    }
    
    public function create()
    {
        $sede = null;
        return Inertia::render('Admin/Sedes/NuevoMostrar', compact('sede'));
    }

    public function store(Request $request)
    {
        $input = $request->validate([
            'descripcion' => 'required',
            //estado' => 'required',
        ]);

        $sede = new Sede;
        $sede->descripcion = $request->descripcion;

        if ($sede->save()) {
            $result = ['successMessage' => 'Sede creado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo crear la Sede'];
        }

        return redirect()->route('admin.sedes.index')->with($result);
    }

    public function update(Request $request, Sede $sede)
    {
        $input = $request->validate([
            'descripcion' => 'required',
            //'estado' => 'required'
        ]);

        $sede->descripcion = $request->descripcion;
        $sede->estado = $request->estado;

        if ($sede->update()) {
            $result = ['successMessage' => 'Actualizado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo actualizar'];
        }

        return redirect()->route('admin.sedes.index')->with($result);
    }

    public function destroy(Sede $sede){
        if ($sede->delete()) {
            $result = ['successMessage' => 'Sede eliminada con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo eliminar la Sede'];
        }

        return redirect()->back()->with($result);
    }

    public function restore($id) 
    {                   
        try {
            $sede = Sede::withTrashed()->findOrFail($id);
            $sede->restore();
            $result = ['successMessage' => 'Sede restaurada con éxito'];
        }
        catch(\Exception $e) {
            $result = ['errorMessage' => 'No se pudo restaurar la Sede'];
            \Log::warning('SedeController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
        }        

        return redirect()->back()->with($result);
    }
}
