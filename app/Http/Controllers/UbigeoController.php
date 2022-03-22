<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ubigeo;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UbigeoController extends Controller
{
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/Ubigeos/Listar');
    }

    $query = Ubigeo::where('id', 'like', '%' . $request->filter . '%')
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

  public function show(Ubigeo $ubigeo){
    $ubigeos = Ubigeo::select('id', 'pais', 'dpto', 'prov', 'dist', 'description', 'flag_upda', 'ubigeo', 'parent_id' )
      ->orderBy('description', 'ASC')
      ->get();
    return Inertia::render('Escalafon/Ubigeos/NuevoMostrar', compact('ubigeo', 'ubigeos'));
  }

  public function create()
  {
    $ubigeo = null;
    $ubigeos = Ubigeo::select('id', 'pais', 'dpto', 'prov', 'dist', 'description', 'flag_upda', 'ubigeo', 'parent_id' )
      ->orderBy('description', 'ASC')
      ->get();
    return Inertia::render('Escalafon/Ubigeos/NuevoMostrar', compact('ubigeo', 'ubigeos'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'pais' => 'required',
      'dpto' => 'required',
      'prov' => 'required',
      'dist' => 'required',
      'description' => 'required',
      'flag_upda' => 'required',
      'ubigeo' => 'required',
    ]);
    $ubigeos = Ubigeo::select('id', 'pais', 'dpto', 'prov', 'dist', 'description', 'flag_upda', 'ubigeo', 'parent_id' )->get();
    $ubigeo = new Ubigeo;
    $ubigeo->id = (count($ubigeos)+2);
    $ubigeo->pais = $request->pais;
    $ubigeo->dpto = $request->dpto;
    $ubigeo->prov = $request->prov;
    $ubigeo->dist = $request->dist;
    $ubigeo->description = $request->description;
    $ubigeo->flag_upda = $request->flag_upda;
    $ubigeo->ubigeo = $request->ubigeo;
    $ubigeo->parent_id = $request->parent_id;

    if ($ubigeo->save()) {
      $result = ['successMessage' => 'Ubigeo creado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el Ubigeo'];
    }
    return redirect()->route('escalafon.ubigeos.index')->with($result);
  }

  public function update(Request $request, Ubigeo $ubigeo)
  {
    $input = $request->validate([
      'pais' => 'required',
      'dpto' => 'required',
      'prov' => 'required',
      'dist' => 'required',
      'description' => 'required',
      'flag_upda' => 'required',
      'ubigeo' => 'required',
      'parent_id' => 'required',
    ]);

    $ubigeo->pais = $request->pais;
    $ubigeo->dpto = $request->dpto;
    $ubigeo->prov = $request->prov;
    $ubigeo->dist = $request->dist;
    $ubigeo->description = $request->description;
    $ubigeo->flag_upda = $request->flag_upda;
    $ubigeo->ubigeo = $request->ubigeo;
    $ubigeo->parent_id = $request->parent_id;

    if ($ubigeo->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('escalafon.ubigeos.index')->with($result);
  }

  public function destroy(Ubigeo $ubigeo){
    if ($ubigeo->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Area'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $ubigeo = Ubigeo::withTrashed()->findOrFail($id);
      $ubigeo->restore();
      $result = ['successMessage' => 'Ubigeo restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el Ubigeo'];
      \Log::warning('UbigeoController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }

  public function getPaises()
    {
      $ubigeos = Ubigeo::select('id', 'description as value', 'description as text')->where('dpto', '00')->where('prov', '00')->where('dist', '00')->get();
      return $ubigeos;
    }

    public function getDepartamentos()
    {
      $ubigeos = Ubigeo::select('id as value', DB::raw("CONCAT(description, ' - ', dpto) AS text"))->where('parent_id', 1)->get();
      return $ubigeos;
    }

    public function getProvincias($dpto)
    {
      $ubigeos = Ubigeo::select('id as value', DB::raw("CONCAT(description, ' - ', prov) AS text"))->where('parent_id', $dpto)->get();
      return $ubigeos;
    }

    public function getDistritos($prov)
    {
      $ubigeos = Ubigeo::select('id as value', DB::raw("CONCAT(description, ' - ', dist) AS text"))->where('parent_id', $prov)->get();
      return $ubigeos;
    }
}
