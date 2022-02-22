<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ubigeo;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class UbigeoController extends Controller
{
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/Ubigeos/Listar');
    }

    $query = Ubigeo::where('departamento', 'like', '%' . $request->filter . '%')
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
    return Inertia::render('Escalafon/Ubigeos/NuevoMostrar', compact('ubigeo'));
  }

  public function create()
  {
    $ubigeo = null;
    return Inertia::render('Escalafon/Ubigeos/NuevoMostrar', compact('ubigeo'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'codigo' => 'required',
      'pais' => 'required',
      'departamento' => 'required',
      'provincia' => 'required',
      'distrito' => 'required',
      'descripcion' => 'required',
    ]);

    $ubigeo = new Ubigeo;
    $ubigeo->codigo = $request->codigo;
    $ubigeo->pais = $request->pais;
    $ubigeo->departamento = $request->departamento;
    $ubigeo->provincia = $request->provincia;
    $ubigeo->distrito = $request->distrito;
    $ubigeo->descripcion = $request->descripcion;

    if ($ubigeo->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }
    dd($result);
    return redirect()->route('escalafon.ubigeos.index')->with($result);
  }

  public function update(Request $request, Ubigeo $ubigeo)
  {
    $input = $request->validate([
      'codigo' => 'required',
      'pais' => 'required',
      'departamento' => 'required',
      'provincia' => 'required',
      'distrito' => 'required',
      'descripcion' => 'descripcion',
    ]);

    $ubigeo->codigo = $request->codigo;
    $ubigeo->pais = $request->pais;
    $ubigeo->departamento = $request->departamento;
    $ubigeo->provincia = $request->provincia;
    $ubigeo->distrito = $request->distrito;
    $ubigeo->descripcion = $request->descripcion;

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
      $result = ['successMessage' => 'Area restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('UbigeoController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }

  public function getPaises()
    {
      $ubigeos = Ubigeo::select('id as value', 'description as text')->where('dpto', '00')->where('prov', '00')->where('dist', '00')->get();
      return $ubigeos;
    }

    public function getDepartamentos()
    {
      $ubigeos = Ubigeo::select('id', 'dpto', DB::raw("CONCAT(description, ' - ', dpto) AS text"), 'description')->where('parent_id', 1)->get();
      return $ubigeos;
    }

    public function getProvincias($dpto)
    {
      $ubigeos = Ubigeo::select('id', 'prov', DB::raw("CONCAT(description, ' - ', prov) AS text"), 'description')->where('parent_id', $dpto)->get();
      return $ubigeos;
    }

    public function getDistritos($prov)
    {
      $ubigeos = Ubigeo::select('id', 'dist', DB::raw("CONCAT(description, ' - ', dist) AS text"), 'description', 'ubigeo')->where('parent_id', $prov)->get();
      return $ubigeos;
    }
}
