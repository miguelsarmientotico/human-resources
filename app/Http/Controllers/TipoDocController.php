<?php

namespace App\Http\Controllers;

use App\Http\Requests\TipoDocStoreRequest;
use App\Http\Requests\TipoDocUpdateRequest;
use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Models\TipoDoc;
use Illuminate\Support\Facades\Log;

class TipoDocController extends Controller
{
    public function buscarTipoDoc($tipo_doc_id)
    {
        $tipo_doc = TipoDoc::where('id', intval($tipo_doc_id))->select('descripcion')->first();
        return $tipo_doc["descripcion"];
    }

    public function index(Request $request)
    {
        if (!$request->has('page')) {
            return Inertia::render('Admin/TipoDocs/Listar');
        }

        $query = TipoDoc::where('id', 'like', '%' . $request->filter . '%')->orderBy('id','ASC');

        $sortby = $request->sortby;

        if ($sortby && !empty($sortby)) {
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
        }
        /*else {
            $query = $query->withTrashed();
        }    */

        return $query->paginate($request->size);
    }

    public function create()
    {
        $tipo_doc = null;
        return Inertia::render('Admin/TipoDocs/NuevoMostrar', compact('tipo_doc'));
    }

    public function store(TipoDocStoreRequest $request)
    {
        //return $request;
        try {
            $tipo_doc = new TipoDoc();
            $tipo_doc->titulo = $request->titulo;
            $tipo_doc->descripcion = $request->descripcion;
            $tipo_doc->ext_permitida = $request->ext_permitida;
            $tipo_doc->save();
            $result = ['successMessage' => 'Tipo de documento creado con éxito'];
        } catch (\Exception $e) {
            $result = ['errorMessage' => 'No se pudo crear el tipo de documento' . $e];
            Log::error('TipoDocController@store, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
        }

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

        return redirect()->route('admin.tipo_docs.index')->with($result);
    }

    public function show(TipoDoc $tipo_doc)
    {
        return Inertia::render('Admin/TipoDocs/NuevoMostrar', compact('tipo_doc'));
    }

    public function update(TipoDocUpdateRequest $request, TipoDoc $tipo_doc)
    {
        try {
            $tipo_doc->titulo = $request->titulo;
            $tipo_doc->descripcion = $request->descripcion;
            $tipo_doc->ext_permitida = $request->ext_permitida;
            $tipo_doc->update();
            $result = ['successMessage' => 'Tipo de documento actualizado con éxito'];
        } catch (\Exception $e) {
            $result = ['errorMessage' => 'No se pudo actualizar el tipo de documento'];
            Log::error('TipoDocController@update, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
        }
        return Inertia::render('Admin/TipoDocs/Listar')->with($result);
        //return redirect()->route('admin.tipo_docs.index')->with($result);

        /*return redirect()->route('conceptos.iniciar')->with($result);
        $validated = $request->validate([
            'descripcion' => 'required|string|max:100',
            'ext_permitida' => 'required|string|max:10',
        ]);

        $tipo_doc->descripcion = $request->descripcion;
        $tipo_doc->ext_permitida = $request->ext_permitida;

        if ($tipo_doc->update()) {
            $result = ['successMessage' => 'Tipo de documento actualizado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo actualizar el tipo de documento'];
        }*/
    }

    public function destroy(TipoDoc $tipo_doc)
    {

        if ($tipo_doc->delete()) {
            $result = ['successMessage' => 'Tipo de documento eliminado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo eliminar'];
        }

        return redirect()->route('admin.tipo_docs.index')->with($result);
    }

    public function restore($tipo_doc_id)
    {
        try {
            $tipo_doc = TipoDoc::withTrashed()->findOrFail($tipo_doc_id);
            $tipo_doc->restore();
            $result = ['successMessage' => 'Restaurado con éxito'];
        } catch (\Exception $e) {
            $result = ['errorMessage' => 'No se pudo restaurar'];
            Log::warning('TipoDocController@restore, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
        }
        return Inertia::render('Admin/TipoDocs/Listar')->with($result);
        //return redirect()->route('admin.tipo_docs.index')->with($result);

        //return response()->json(['result' => $result, 'status' => true], 200);
    }
}
