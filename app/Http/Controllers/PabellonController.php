<?php

namespace App\Http\Controllers;

use App\Models\Area;
use Illuminate\Http\Request;
use App\Models\Pabellon;
use App\Models\Sede;
use App\Models\Turno;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class PabellonController extends Controller
{
    public function index(Request $request)
    {
        if(!$request->has('page')){
            return Inertia::render('Admin/Pabellones/Listar');
        }

        // $query = \DB::table('pabellones')
        //     ->select('id','area_id','sede_id','turno_id','descripcion','estado')
        //     ->where('descripcion', 'like', '%' . $request->filter . '%'); 
        $query = Pabellon::with('sede')
                        ->where('descripcion', 'like', '%' . $request->filter . '%'); 
        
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

    public function show(Pabellon $pabellon){
        
        $sedes = Sede::select('id as value', 'descripcion as text')->get();
        return Inertia::render('Admin/Pabellones/NuevoMostrar', compact('pabellon','sedes'));
    }
    
    public function create()
    {
        error_log("created is called");
        $pabellon = new Pabellon();
        $sedes = Sede::select('id as value', 'descripcion as text')->get();
        
        return Inertia::render('Admin/Pabellones/NuevoMostrar', compact('pabellon','sedes'));
    }

    public function store(Request $request)
    {
        $input = $request->validate([
            'sede_id' => 'required',
            'descripcion' => 'required',
        ]);

        $pabellon = new Pabellon;
        $pabellon->sede_id = $request->sede_id;
        $pabellon->descripcion = $request->descripcion;

        if ($pabellon->save()) {
            $result = ['successMessage' => 'Pabellon creado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo crear el pabellon'];
        }

        return redirect()->route('admin.pabellones.index')->with($result);
    }

    public function update(Request $request, Pabellon $pabellon)
    {
        $input = $request->validate([
            'sede_id' => 'required',
            'descripcion' => 'required',
            
        ]);

        $pabellon->sede_id = $request->sede_id;
        $pabellon->descripcion = $request->descripcion;
        $pabellon->estado = $request->estado;

        if ($pabellon->update()) {
            $result = ['successMessage' => 'Actualizado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo actualizar'];
        }

        return redirect()->route('admin.pabellones.index')->with($result);
    }

    public function destroy(Pabellon $pabellon){
        if ($pabellon->delete()) {
            $result = ['successMessage' => 'Pabellon eliminada con éxito'];
        } else {
            $pabellon = ['errorMessage' => 'No se pudo eliminar el pabellon'];
        }

        return redirect()->back()->with($result);
    }

    public function restore($id) 
    {                   
        try {
            $pabellon = Pabellon::withTrashed()->findOrFail($id);
            $pabellon->restore();
            $result = ['successMessage' => 'Pabellon restaurado con éxito'];
        }
        catch(\Exception $e) {
            $result = ['errorMessage' => 'No se pudo restaurar el pabellon'];
            \Log::warning('PabellonController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
        }        

        return redirect()->back()->with($result);
    }
}
