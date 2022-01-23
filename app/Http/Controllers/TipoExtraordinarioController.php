<?php

namespace App\Http\Controllers;

use App\Http\Requests\TipoExtraordinarioStoreRequest;
use App\Http\Requests\TipoExtraordinarioUpdateRequest;
use Illuminate\Http\Request;
use App\Models\TipoExtraordinario;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class TipoExtraordinarioController extends Controller
{
    public function index(Request $request)
    {
        if(!$request->has('page')){
            return Inertia::render('Admin/TipoExtraordinarios/Listar');
        }

        $query = TipoExtraordinario::where('id', 'like', '%' . $request->filter . '%')->orderBy('id','ASC'); 
        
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

    public function show(TipoExtraordinario $tipo_extraordinario){
        return Inertia::render('Admin/TipoExtraordinarios/NuevoMostrar', compact('tipo_extraordinario'));
    }

    public function list()
    {
        $tipos = TipoExtraordinario::where('estado', true)->get();
        return $tipos;
    }

    public function create()
    {
        $tipo_extraordinario = null;
        return Inertia::render('Admin/TipoExtraordinarios/NuevoMostrar', compact('tipo_extraordinario'));
    }

    public function store(TipoExtraordinarioStoreRequest $request)
    {
        /*$input = $request->validate([
            'id' => 'required',
            'descripcion' => 'required',
            'estado' => 'required|boolean',
            'responsable' => 'required',
        ]);*/
        //return $request;
        try {
            $tipo_extraordinario = new TipoExtraordinario();
            $tipo_extraordinario->id = $request->id;
            $tipo_extraordinario->descripcion = $request->descripcion;
            $tipo_extraordinario->estado = $request->estado;
            $tipo_extraordinario->save();
            $result = ['successMessage' => 'Tipo de extraordinario creado con éxito'];
        } catch (\Exception $e) {
            $result = ['errorMessage' => 'No se pudo crear el Tipo de extraordinario' . $e];
            Log::error('TipoExtraordinarioController@store, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
        }
        return Inertia::render('Admin/TipoExtraordinarios/Listar')->with($result);
    
        //return redirect()->route('admin.tipo_extraordinarios.index')->with($result);

        //return redirect()->route('conceptos.iniciar')->with($result);
        /*$validated = $request->validate([
            'descripcion' => 'required|string|max:100',
            'ext_permitida' => 'required|string|max:10',
        ]);*/

        /*$tipo_doc = TipoDoc::create($request);

        if ($tipo_doc) {
            $result = ['successMessage' => ''];
        } else {
            $result = ['errorMessage' => ''];
        }*/

        /*return redirect()->route('admin.tipo_docs.index')->with($result);

        $tipo_extraordinario = new TipoExtraordinario;
        $tipo_extraordinario->id = $request->id;
        $tipo_extraordinario->descripcion = $request->descripcion;
        $tipo_extraordinario->estado = $request->estado;
        $tipo_extraordinario->responsable = $request->responsable;

        if ($tipo_extraordinario->save()) {
            $result = ['successMessage' => 'Tipo de extraordinario creado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo crear el Tipo de extraordinario'];
        }*/

        
    }

    public function update(TipoExtraordinarioUpdateRequest $request, TipoExtraordinario $tipo_extraordinario)
    {
        try {
            $tipo_extraordinario->id = $request->id;
            $tipo_extraordinario->descripcion = $request->descripcion;
            $tipo_extraordinario->estado = $request->estado;
            $tipo_extraordinario->update();
            $result = ['successMessage' => 'Tipo de extraordinario actualizado con éxito'];
        } catch (\Exception $e) {
            $result = ['errorMessage' => 'No se pudo actualizar el tipo de extraordinario'];
            Log::error('TipoExtraordinarioController@update, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
        }
        return Inertia::render('Admin/TipoExtraordinarios/Listar')->with($result);
        //return redirect()->route('admin.tipo_extraordinarios.index')->with($result);
        /*$request->validate([
            'descripcion' => 'required',
            'estado' => 'required|boolean',
            'responsable' => 'required',
        ]);

        $tipo_extraordinario->descripcion = $request->descripcion;
        $tipo_extraordinario->estado = $request->estado;
        $tipo_extraordinario->responsable = $request->responsable;

        if ($tipo_extraordinario->update()) {
            $result = ['successMessage' => 'Actualizado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo actualizar'];
        }*/

        
    }

    public function destroy(TipoExtraordinario $tipo_extraordinario){
        if ($tipo_extraordinario->delete()) {
            $result = ['successMessage' => 'Tipo de extraordinario eliminado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo eliminar el Tipo de extraordinario'];
        }

        return redirect()->back()->with($result);
    }

    public function restore($tipo_extraordinario_id) 
    {                   
        try {
            $tipo_extraordinario = TipoExtraordinario::withTrashed()->findOrFail($tipo_extraordinario_id);
            $tipo_extraordinario->restore();
            $result = ['successMessage' => 'Tipo de extraordinario restaurado con éxito'];
        }
        catch(\Exception $e) {
            $result = ['errorMessage' => 'No se pudo restaurar el Tipo de extraordinario'];
            Log::warning('TipoExtraordinarioController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
        }        

        return redirect()->back()->with($result);
    }
}
