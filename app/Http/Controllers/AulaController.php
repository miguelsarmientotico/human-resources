<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aula;
use App\Models\Pabellon;
use App\Models\Sede;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class AulaController extends Controller
{
    public function index(Request $request)
    {
        if(!$request->has('page')){
            return Inertia::render('Admin/Aulas/Listar');
        }
        $query =Aula::with('sede','pabellon')
                    ->where('nombre', 'like', '%' . $request->filter . '%')
                    ->orderBy('id', 'ASC'); 
        
        $sortby = $request->sortby;

        if ($sortby && !empty($sortby)) {                        
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
        }
        /*else {
            $query = $query->withTrashed();
        }  */      

        return $query->paginate($request->size);
    }  

    public function show(Aula $aula){
        
        $sedes = Sede::select('id as value', 'descripcion as text')->orderBy('id', 'ASC')->get();
        $pabellones = Pabellon::select('id as value', 'descripcion as text')->orderBy('id', 'ASC')->get();
        
        return Inertia::render('Admin/Aulas/NuevoMostrar', compact('aula','sedes','pabellones'));
    }
    
    public function create()
    {
        $aula = New Aula;
        $sedes = Sede::select('id as value', 'descripcion as text')->orderBy('id', 'ASC')->get();
        $pabellones = Pabellon::select('id as value', 'descripcion as text')->orderBy('id', 'ASC')->get();
        return Inertia::render('Admin/Aulas/NuevoMostrar', compact('aula','sedes','pabellones'));
    }

    public function store(Request $request)
    {
        $input = $request->validate([
            'sede_id' => 'required',
            'pabellon_id' => 'required',
            'nombre' => 'required',
        ]);

        $aula = new Aula;
        $aula->sede_id = $request->sede_id;
        $aula->pabellon_id = $request->pabellon_id;
        $aula->nombre = $request->nombre;



        if ($aula->save()) {
            $result = ['successMessage' => 'Aula creada con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo crear el Aula'];
        }

        return redirect()->route('admin.aulas.index')->with($result);
    }

    public function update(Request $request, Aula $aula)
    {
        $input = $request->validate([
            'sede_id' => 'required',
            'nombre' => 'required',
        ]);

        $aula->sede_id = $request->sede_id;
        $aula->pabellon_id = $request->pabellon_id;
        $aula->nombre = $request->nombre;


        if ($aula->update()) {
            $result = ['successMessage' => 'Actualizado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo actualizar'];
        }

        return redirect()->route('admin.aulas.index')->with($result);
    }

    public function destroy(Aula $aula){
        if ($aula->delete()) {
            $result = ['successMessage' => 'Aula eliminada con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo eliminar el Aula'];
        }

        return redirect()->back()->with($result);
    }

    public function restore($id) 
    {                   
        try {
            $aula = Aula::withTrashed()->findOrFail($id);
            $aula->restore();
            $result = ['successMessage' => 'Aula restaurada con éxito'];
        }
        catch(\Exception $e) {
            $result = ['errorMessage' => 'No se pudo restaurar el Aula'];
            \Log::warning('AulaController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
        }        

        return redirect()->back()->with($result);
    }
}
