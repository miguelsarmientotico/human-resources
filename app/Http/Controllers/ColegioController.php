<?php

namespace App\Http\Controllers;

use App\Http\Requests\ColegioStoreRequest;
use App\Http\Requests\ColegioUpdateRequest;
use Illuminate\Http\Request;
use App\Models\Colegio;
use App\Models\Ubigeo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

use function GuzzleHttp\Promise\all;

class ColegioController extends Controller
{
    public function index(Request $request)
    {
        if (!$request->has('page')) {
            return Inertia::render('Admin/Colegios/Listar');
        }

        $query = Colegio::where('codigo_modular', 'like', '%' . $request->filter . '%')
                        ->orWhere('nombre', 'like', '%' . $request->filter . '%')
                        ->orderBy('nombre', 'ASC');

        $sortby = $request->sortby;

        if ($sortby && !empty($sortby)) {
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
        }

        return $query->paginate($request->size);
    }

    public function getByUbigeo($ubigeo_id)
    {
        $colegios = Colegio::where('ubig_dire_id', $ubigeo_id)->orderBy('nombre', 'ASC')->get();
        return $colegios;
    }

    public function getByCod($cod)
    {
        $colegio = Colegio::where('codigo', $cod)->first();
        return $colegio;
    }

    public function show(Colegio $colegio){
        //return $colegio;
        $colegio->provincia = Ubigeo::where('ubigeo', $colegio->ubig_dire_id)->first()->parent_id;
        $colegio->departamento = Ubigeo::where('id', $colegio->provincia)->first()->parent_id;
        $departamentos = Ubigeo::select('id', 'dpto', DB::raw("CONCAT(description, ' - ', dpto) AS descodigo"), 'description')->where('parent_id', 1)->get();
        //$ubigeos = Ubigeo::select('ubigeo as value', 'description as text')->get();
        return Inertia::render('Admin/Colegios/NuevoMostrar', compact('colegio', 'departamentos'));  
    }

    public function create()
    {
        $colegio = new Colegio();
        $colegio->nombre = "";
        $colegio->codigo_modular = "";
        $colegio->tipo = null;
        $colegio->ubig_dire_id = null;

        $departamentos = Ubigeo::select('id', 'dpto', DB::raw("CONCAT(description, ' - ', dpto) AS descodigo"), 'description')->where('parent_id', 1)->get();
        //$ubigeos = Ubigeo::select('ubigeo as value', 'description as text')->get();
        return Inertia::render('Admin/Colegios/NuevoMostrar', compact('colegio', 'departamentos'));
    }

    public function store(ColegioStoreRequest $request)
    {
        try {
            $colegio = new Colegio;
            //$colegio->codigo = $request->codigo;
            $colegio->codigo = ((int)Colegio::withTrashed()->latest('codigo')->first()->codigo) +1;
            $colegio->nombre = $request->nombre;
            $colegio->tipo = $request->tipo;
            $colegio->codigo_modular = $request->codigo_modular;
            //$colegio->nivel = $request->nivel;
            //$colegio->pais = $request->pais;
            $colegio->ubig_dire_id = $request->ubig_dire_id;
            $colegio->cuenta_id = auth()->user()->id;
            $colegio->save();
            $result = ['successMessage' => 'Colegio creado con éxito'];
        } catch (\Exception $e) {
            $result = ['errorMessage' => 'No se pudo crear el colegio' . $e];
            Log::error('ColegioController@store, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
        }
        return redirect()->route('admin.colegios.index')->with($result);
        //return redirect()->route('admin.tipo_extraordinarios.index')->with($result);
        /*$input = $request->validate([
            'nombre' => 'required|max:60',
            'tipo' => 'required|max:1',
            'nivel' => 'required|max:4',
            'pais' => 'required|max:3',
            'ubig_dire_id' => 'required|integer',
        ]);*/

        /*$colegio = \App\Models\Colegio::create([
            'nombre' => $input['nombre'],
            'tipo' => $input['tipo'],
            'nivel' => $input['nivel'],
            'pais' => $input['pais'],
            'ubig_dire_id' => $input['ubig_dire_id'],
            'cuenta_id' => auth()->user()->id,
        ]);*/
        /*$colegio = new Colegio;
        $colegio->nombre = $input['nombre'];
        $colegio->tipo = $input['tipo'];
        $colegio->nivel = $input['nivel'];
        $colegio->pais = $input['pais'];
        $colegio->ubig_dire_id = $input['ubig_dire_id'];
        $colegio->cuenta_id = auth()->user()->id;
        $colegio->save();

        if ($colegio) {
            $result = ['successMessage' => 'Colegio creado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo crear el colegio'];
        }*/
    }

    public function update(ColegioUpdateRequest $request, Colegio $colegio)
    {
        try {
            //$colegio->codigo = $request->codigo;
            $colegio->nombre = $request->nombre;
            $colegio->tipo = $request->tipo;
            $colegio->codigo_modular = $request->codigo_modular;
            //$colegio->nivel = $request->nivel;
            //$colegio->pais = $request->pais;
            $colegio->ubig_dire_id = $request->ubig_dire_id;
            $colegio->cuenta_id = auth()->user()->id;
            $colegio->update();
            $result = ['successMessage' => 'Colegio actualizado con éxito'];
        } catch (\Exception $e) {
            $result = ['errorMessage' => 'No se pudo actualizar el colegio' . $e];
            Log::error('ColegioController@update, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
        }
        return redirect()->route('admin.colegios.index')->with($result);
    }

    public function destroy(Colegio $colegio)
    {
        if ($colegio->delete()) {
            $result = ['successMessage' => 'Autoridad eliminada con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo eliminar la autoridad'];
        }

        return redirect()->back()->with($result);
    }

    public function restore($colegio_id)
    {
        try {
            $colegio = Colegio::withTrashed()->findOrFail($colegio_id);
            //$operador = Colegio::findOrFail($operador_id);
            $colegio->restore();
            $result = ['successMessage' => 'Colegio restaurado con éxito'];
        } catch (\Exception $e) {
            $result = ['errorMessage' => 'No se pudo restaurar el colegio'];
            \Log::warning('ColegioController@restore, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
        }

        return redirect()->back()->with($result);
    }
}
