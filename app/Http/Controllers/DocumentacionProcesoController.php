<?php

namespace App\Http\Controllers;

use App\Http\Requests\DocumentacionProcesoStoreRequest;
use App\Http\Requests\DocumentacionProcesoUpdateRequest;
use Illuminate\Http\Request;
use App\Models\DocumentacionProceso;
use App\Models\Proceso;
use App\Models\TipoExtraordinario;
use App\Models\TipoDoc;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class DocumentacionProcesoController extends Controller
{
    public function index(Request $request)
    {
        if (!$request->has('page')) {
            return Inertia::render('Admin/DocumentacionProcesos/Listar');
        }

        $query = DB::table('documentacion_procesos as dp')
            ->join('procesos as p', 'p.id', '=', 'dp.proceso_id')
            ->leftJoin('tipo_extraordinarios as te', 'te.id', '=', 'dp.tipo_extraordinario_id')
            ->join('tipodocs as doc', 'doc.id', '=', 'dp.tipodoc_id')
            ->select('p.descripcion as proceso', 'te.descripcion as tipo_ext', 'doc.titulo as docs', 'dp.*')
            ->where('proceso_id', 'like', '%' . $request->filter . '%')
            ->orderBy('p.id','ASC')
            ->orderBy('te.id','ASC')
            ->orderBy('doc.id','ASC');

        $sortby = $request->sortby;

        if ($sortby && !empty($sortby)) {
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection)->orderBy('te.descripcion','ASC');
        }

        return $query->paginate($request->size);
    }

    public function show(DocumentacionProceso $documentacion_proceso)
    {
        //return $documentacion_proceso;
        $procesos = Proceso::select('id as value', 'descripcion as text')->get();
        $tipo_extraordinarios = TipoExtraordinario::select('id as value', 'descripcion as text')->orderBy('id','ASC')->get();
        $tipodocs = TipoDoc::select('id as value', 'titulo as text')->orderBy('id','ASC')->get();
        return Inertia::render('Admin/DocumentacionProcesos/NuevoMostrar', compact('documentacion_proceso', 'procesos', 'tipo_extraordinarios', 'tipodocs'));
    }

    public function create()
    {
        $documentacion_proceso = null;
        $procesos = Proceso::select('id as value', 'descripcion as text')->get();
        $tipo_extraordinarios = TipoExtraordinario::select('id as value', 'descripcion as text')->orderBy('id','ASC')->get();
        $tipodocs = TipoDoc::select('id as value', 'titulo as text')->orderBy('id','ASC')->get();
        return Inertia::render('Admin/DocumentacionProcesos/NuevoMostrar', compact('documentacion_proceso', 'procesos', 'tipo_extraordinarios', 'tipodocs'));
    }

    public function store(DocumentacionProcesoStoreRequest $request)
    {
        try {
            $documentacion_proceso = new DocumentacionProceso;
            $documentacion_proceso->proceso_id = $request->proceso_id;
            $documentacion_proceso->tipo_extraordinario_id = $request->tipo_extraordinario_id;
            $documentacion_proceso->tipodoc_id = $request->tipodoc_id;
            $documentacion_proceso->descripcion = $request->descripcion;
            $documentacion_proceso->estado = $request->estado;
            $documentacion_proceso->save();
            $result = ['successMessage' => 'Documentación creada con éxito'];
        } catch (\Exception $e) {
            $result = ['errorMessage' => 'No se pudo crear la Documentación' . $e];
            Log::error('DocumentacionProcesoController@store, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
        }
        return Inertia::render('Admin/DocumentacionProcesos/Listar')->with($result);

        //return redirect()->route('admin.documentacion_procesos.index')->with($result);
        /*$input = $request->validate([
            'proceso_id' => 'required',
            //'tipo_extraordinario_id' => 'required',
            'tipodoc_id' => 'required',
            'estado' => 'required|boolean',
        ]);

        $documentacion_proceso = new DocumentacionProceso;
        $documentacion_proceso->proceso_id = $request->proceso_id;
        $documentacion_proceso->tipo_extraordinario_id = $request->tipo_extraordinario_id;
        $documentacion_proceso->tipodoc_id = $request->tipodoc_id;
        $documentacion_proceso->estado = $request->estado;

        if ($documentacion_proceso->save()) {
            $result = ['successMessage' => 'Documentación creada con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo crear la Documentación'];
        }*/
    }

    public function update(DocumentacionProcesoUpdateRequest $request, DocumentacionProceso $documentacion_proceso)
    {
        try {
            $documentacion_proceso->proceso_id = $request->proceso_id;
            $documentacion_proceso->tipo_extraordinario_id = $request->tipo_extraordinario_id;
            $documentacion_proceso->tipodoc_id = $request->tipodoc_id;
            $documentacion_proceso->descripcion = $request->descripcion;
            $documentacion_proceso->estado = $request->estado;
            $documentacion_proceso->update();
            $result = ['successMessage' => 'Documentación actualizada con éxito'];
        } catch (\Exception $e) {
            $result = ['errorMessage' => 'No se pudo actualizar la Documentación' . $e];
            Log::error('DocumentacionProcesoController@update, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
        }
        return Inertia::render('Admin/DocumentacionProcesos/Listar')->with($result);
        //return redirect()->route('admin.documentacion_procesos.index')->with($result);
        /*$request->validate([
            'proceso_id' => 'required',
            //'tipo_extraordinario_id' => 'required',
            'tipodoc_id' => 'required',
            'estado' => 'required|boolean',
        ]);

        $documentacion_proceso->proceso_id = $request->proceso_id;
        $documentacion_proceso->tipo_extraordinario_id = $request->tipo_extraordinario_id;
        $documentacion_proceso->tipodoc_id = $request->tipodoc_id;
        $documentacion_proceso->estado = $request->estado;

        if ($documentacion_proceso->update()) {
            $result = ['successMessage' => 'Actualizado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo actualizar'];
        }*/

        //return redirect()->route('admin.documentacion_procesos.index')->with($result);
    }

    public function destroy(DocumentacionProceso $documentacion_proceso)
    {
        if ($documentacion_proceso->delete()) {
            $result = ['successMessage' => 'Documentación eliminada con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo eliminar la Documentación'];
        }

        return redirect()->back()->with($result);
    }

    public function restore($documento_id)
    {
        try {
            $documentacion_proceso = DocumentacionProceso::withTrashed()->findOrFail($documento_id);
            $documentacion_proceso->restore();
            $result = ['successMessage' => 'Documentación restaurada con éxito'];
        } catch (\Exception $e) {
            $result = ['errorMessage' => 'No se pudo restaurar la Documentación'];
            Log::warning('DocumentacionProcesoController@restore, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
        }

        return redirect()->back()->with($result);
    }
}
