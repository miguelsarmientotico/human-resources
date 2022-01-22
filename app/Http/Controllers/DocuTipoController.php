<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DocuTipo;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class DocuTipoController extends Controller
{
    public function getTiposDocumentos()
    {
        $docutipos = DocuTipo::where('status', true)->get();
        return $docutipos;
    }

    public function buscarDocuTipo($docu_tipo_id)
    {
        $tipo_doc = DocuTipo::where('id', intval($docu_tipo_id))->select('desc')->first();
        return $tipo_doc["desc"];
    }

    public function index(Request $request)
    {
        if(!$request->has('page')){
            return Inertia::render('Admin/DocuTipos/Listar');
        }

        $query = \DB::table('docu_tipos')
            ->select('id','desc','abrev','status')
            ->where('desc', 'like', '%' . $request->filter . '%'); 
        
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

    public function show(DocuTipo $docu_tipo){

        return Inertia::render('Admin/DocuTipos/NuevoMostrar', compact('docu_tipo'));  
    }

    public function create()
    {
        $docutipo = new DocuTipo();
        $docutipo->desc = "";
        $docutipo->abrev = "";
        $docutipo->status = "";

        return Inertia::render('Admin/DocuTipos/NuevoMostrar', compact('docutipo'));
    }

    public function store(Request $request)
    {
        $input = $request->validate([
            'desc' => 'required',
            'abrev' => 'required',
            'status' => 'required',
        ]);


        $docutipo = new DocuTipo;
        $docutipo->desc = $request->desc;
        $docutipo->abrev = $request->abrev;
        $docutipo->status = $request->status;

        if ($docutipo->save()) {
            $result = ['successMessage' => 'Tipo de documento de identidad creado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo crear el Tipo de documento de identidad'];
        }

        return redirect()->route('admin.docu_tipos.index')->with($result);  
    }

    public function update(Request $request, DocuTipo $docu_tipo)
    {
        $request->validate([
            'desc' => 'required',
            'abrev' => 'required',
            'status' => 'required',
        ]);

        $docu_tipo->desc = $request->desc;
        $docu_tipo->abrev = $request->abrev;
        $docu_tipo->status = $request->status;

        if ($docu_tipo->update()) {
            $result = ['successMessage' => 'Actualizado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo actualizar'];
        }

        return redirect()->route('admin.docu_tipos.index')->with($result);
    }

    public function destroy(DocuTipo $docutipo){
        if ($docutipo->delete()) {
            $result = ['successMessage' => 'Tipo de Documento de identidad eliminado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo eliminar el Tipo de Documento de identidad'];
        }

        return redirect()->back()->with($result);
    }

    public function restore($docutipo_id) 
    {                   
        try {
            $docutipo = DocuTipo::withTrashed()->findOrFail($docutipo_id);
            $docutipo->restore();
            $result = ['successMessage' => 'Tipo de Documento de identidad restaurado con éxito'];
        }
        catch(\Exception $e) {
            $result = ['errorMessage' => 'No se pudo restaurar el Tipo de Documento de identidad'];
            \Log::warning('DocuTipoController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
        }        

        return redirect()->back()->with($result);
    }

}
