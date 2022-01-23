<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Area;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class AreaController extends Controller
{
    public function index(Request $request)
    {
        if(!$request->has('page')){
            return Inertia::render('Admin/Areas/Listar');
        }

        $query = Area::where('descripcion', 'like', '%' . $request->filter . '%')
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

    public function show(Area $area){
        return Inertia::render('Admin/Areas/NuevoMostrar', compact('area'));
    }
    
    public function create()
    {
        $area = null;
        return Inertia::render('Admin/Areas/NuevoMostrar', compact('area'));
    }

    public function store(Request $request)
    {
        $input = $request->validate([
            'descripcion' => 'required',
            'sigla' => 'required',
            //'estado' => 'required',
        ]);

        $area = new Area;
        $area->descripcion = $request->descripcion;
        $area->sigla = $request->sigla;

        if ($area->save()) {
            $result = ['successMessage' => 'Area creada con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo crear el Area'];
        }

        return redirect()->route('admin.areas.index')->with($result);
    }

    public function update(Request $request, Area $area)
    {
        $input = $request->validate([
            'descripcion' => 'required',
            'sigla' => 'required',
            //'estado' => 'required'
        ]);

        $area->descripcion = $request->descripcion;
        $area->sigla = $request->sigla;
        $area->estado = $request->estado;

        if ($area->update()) {
            $result = ['successMessage' => 'Actualizado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo actualizar'];
        }

        return redirect()->route('admin.areas.index')->with($result);
    }

    public function destroy(Area $area){
        if ($area->delete()) {
            $result = ['successMessage' => 'Area eliminada con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo eliminar el Area'];
        }

        return redirect()->back()->with($result);
    }

    public function restore($id) 
    {                   
        try {
            $area = Area::withTrashed()->findOrFail($id);
            $area->restore();
            $result = ['successMessage' => 'Area restaurada con éxito'];
        }
        catch(\Exception $e) {
            $result = ['errorMessage' => 'No se pudo restaurar el area'];
            \Log::warning('AreaController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
        }        

        return redirect()->back()->with($result);
    }
}
