<?php

namespace App\Http\Controllers;

use App\Http\Requests\UbigeoStoreRequest;
use App\Http\Requests\UbigeoUpdateRequest;
use App\Models\Alumno;
use App\Models\Ubigeo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Illuminate\Support\Facades\Log;

class UbigeoController extends Controller
{
    public function index(Request $request)
    {
        if(!$request->has('page')){
            return Inertia::render('Admin/Ubigeos/Listar');
        }

        $query = Ubigeo::where('ubigeos.description', 'like', '%' . $request->filter . '%'); 
        
        $sortby = $request->sortby;

        if ($sortby && !empty($sortby)) {                        
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
        }

        return $query->paginate($request->size);
    }

    public function find($id)
    {
        return Ubigeo::findOrFail($id);
    }

    public function getPaises()
    {
        $ubigeos = Ubigeo::select('id', 'pais', 'description', 'ubigeo')->where('dpto', '00')->where('prov', '00')->where('dist', '00')->get();
        //\Log::info($ubigeos);
        return $ubigeos;
    }

    public function getDepartamentos()
    {
        //$ubigeos = Ubigeo::select('dpto', DB::raw("CONCAT(description, ' - ', dpto) AS descodigo"), 'description')->where('pais', 'PER')->where('dpto', '!=', '00')->where('prov', '00')->where('dist', '00')->get();
        $ubigeos = Ubigeo::select('id', 'dpto', DB::raw("CONCAT(description, ' - ', dpto) AS descodigo"), 'description')->where('parent_id', 1)->get();
        return $ubigeos;
    }

    public function getProvincias($dpto)
    {
        $ubigeos = Ubigeo::select('id', 'prov', DB::raw("CONCAT(description, ' - ', prov) AS descodigo"), 'description')->where('parent_id', $dpto)->get();
        //$ubigeos = Ubigeo::select('prov', DB::raw("CONCAT(description, ' - ', prov) AS descodigo"), 'description')->where('dpto', '=', $dpto)->where('prov', '<>', '00')->where('dist', '00')->get();
        return $ubigeos;
    }

    public function getDistritos($prov)
    {
        $ubigeos = Ubigeo::select('id', 'dist', DB::raw("CONCAT(description, ' - ', dist) AS descodigo"), 'description', 'ubigeo')->where('parent_id', $prov)->get();
        //$ubigeos = Ubigeo::select('id', 'dist', DB::raw("CONCAT(description, ' - ', dist) AS descodigo"), 'description', 'ubigeo')->where('dpto', '=', $dpto)->where('prov', '=', $prov)->where('dist', '<>', '00')->get();
        return $ubigeos;
    }

    public function show(Ubigeo $ubigeo){
        return Inertia::render('Admin/Ubigeos/NuevoMostrar', compact('ubigeo'));  
    }

    public function create(){
        $ubigeo = new Ubigeo();
        return Inertia::render('Admin/Ubigeos/NuevoMostrar', compact('ubigeo'));
    }

    public function store(UbigeoStoreRequest $request)
    {
        try{
            $ubigeo = new Ubigeo();
            $ubigeo->pais = $request->pais;
            $ubigeo->dpto = $request->dpto;
            $ubigeo->prov = $request->prov;
            $ubigeo->dist = $request->dist;
            $ubigeo->description = $request->description;
            $ubigeo->flag_upda = $request->flag_upda;
            $ubigeo->ubigeo = $request->ubi;
            $ubigeo->save();
            $result = ['successMessage' => 'Ubigeo creado con éxito'];
        }catch (\Exception $e){
            $result = ['errorMessage' => 'No se pudo crear el ubigeo' . $e];
            Log::error('UbigeoController@store, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
        }
        return redirect()->route('admin.ubigeos.index')->with($result);

        /*
        $input = $request->validate([
            'pais' => 'required|size:3',
            'dpto' => 'required|digits:2',
            'prov' => 'required|digits:2',
            'dist' => 'required|digits:2',
            'description' => 'required|max:60',
            'flag_upda' => 'required|boolean',
        ]);

        $ubigeo = Ubigeo::create($input);
        
        if ($ubigeo) {
            $result = ['successMessage' => 'Ubigeo creado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo crear el ubigeo'];
        }

        return redirect()->route('admin.ubigeos.index')->with($result);  
        */
    }

    public function update(UbigeoUpdateRequest $request, Ubigeo $ubigeo)
    {
        try{
            $ubigeo->pais = $request->pais;
            $ubigeo->dpto = $request->dpto;
            $ubigeo->prov = $request->prov;
            $ubigeo->dist = $request->dist;
            $ubigeo->description = $request->description;
            $ubigeo->flag_upda = $request->flag_upda;
            $ubigeo->ubigeo = $request->ubi;
            $ubigeo->update();
            $result = ['successMessage' => 'Actualizado con éxito'];
        } catch (\Exception $e) {
            $result = ['errorMessage' => 'No se pudo actualizar'];
            Log::error('UbigeoController@update, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
        }
        return redirect()->route('admin.ubigeos.index')->with($result);

        /*
        $input = $request->validate([
            'pais' => 'required|size:3',
            'dpto' => 'required|digits:2',
            'prov' => 'required|digits:2',
            'dist' => 'required|digits:2',
            'description' => 'required|max:60',
            'flag_upda' => 'required|boolean',
        ]);

        $ubigeo->pais = $request->pais;
        $ubigeo->dpto = $request->dpto;
        $ubigeo->prov = $request->prov;
        $ubigeo->dist = $request->dist;
        $ubigeo->description = $request->description;
        $ubigeo->flag_upda = $request->flag_upda;

        if ($ubigeo->update()) {
            $result = ['successMessage' => 'Actualizado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo actualizar'];
        }

        return redirect()->route('admin.ubigeos.index')->with($result);
        */
    }

    public function destroy(Ubigeo $ubigeo){
        if ($ubigeo->delete()) {
            $result = ['successMessage' => 'Ubigeo eliminado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo eliminar el ubigeo'];
        }

        return redirect()->back()->with($result);
    }

    public function create_parents()
    {
        //obtener los paises
        $paises = Ubigeo::where('dpto', '00')->where('prov', '00')->where('dist', '00')->where('ubigeo', '000000')->get();

        foreach ($paises as $key => $pais) {
            $this->actualizarDepartamentos($pais->id, $pais->pais);
        }

        //obtener los departamentos
        $departamentos = Ubigeo::where('dpto','<>','00')->where('prov', '00')->where('dist', '00')->get();

        foreach ($departamentos as $key => $departamento) {
            $this->actualizarProvincias($departamento->id, $departamento->dpto);
        }

        //obtener las provincias
        $provincias = Ubigeo::where('dpto','<>','00')->where('prov', '<>', '00')->where('dist', '00')->get();

        foreach ($provincias as $key => $provincia) {
            $this->actualizarDistritos($provincia->id, $provincia->dpto, $provincia->prov);
        }
 
        return $paises;
    }

    public function actualizarDepartamentos($parent_id, $pais) {
        //ubicar departamentos
        $departamentos = Ubigeo::where('pais', $pais)->where('dpto', '<>', '00')->where('prov', '00')->where('dist', '00')->get();

        foreach ($departamentos as $key => $departamento) {
            $ubigeo = Ubigeo::find($departamento->id);
            $ubigeo->parent_id = $parent_id;
            $ubigeo->save();
        }        
    }

    public function actualizarProvincias($parent_id, $dpto) {
        //ubicar provincias
        $provincias = Ubigeo::where('dpto', $dpto)->where('prov', '<>','00')->where('dist', '00')->get();

        foreach ($provincias as $key => $provincia) {
            $ubigeo = Ubigeo::find($provincia->id);
            $ubigeo->parent_id = $parent_id;
            $ubigeo->save();
        }        
    }

    public function actualizarDistritos($parent_id, $dpto, $prov) {
        //ubicar distritos
        $distritos = Ubigeo::where('dpto', $dpto)->where('prov', $prov)->where('dist', '<>', '00')->get();

        //\Log::info($distritos);

        foreach ($distritos as $key => $distrito) {
            $ubigeo = Ubigeo::find($distrito->id);
            $ubigeo->parent_id = $parent_id;
            $ubigeo->save();
        }        
    } 
}
