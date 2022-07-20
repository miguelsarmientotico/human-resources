<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoTrabajador;
use App\Models\CondicionTrabajador;
use App\Models\CategoriaTrabajador;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class CategoriaTrabajadorController extends Controller
{
    //
  public function index(Request $request)
  {
    $tipo_trabajadores = TipoTrabajador::select('id', 'nombre')->get();
    $condicion_trabajadores = CondicionTrabajador::select('id', 'nombre')->get();
    if(!$request->has('page')){
      return Inertia::render('Escalafon/CategoriaTrabajadores/Listar', compact('tipo_trabajadores', 'condicion_trabajadores'));
    }

    $query = CategoriaTrabajador::with('condicion_trabajador')->where('nombre', 'like', '%' . $request->filter . '%');
    //$query = CondicionTrabajadores::join('')->where('descripcion', 'like', '%' . $request->filter . '%') ->orderBy('id', 'ASC');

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

  public function show(CategoriaTrabajador $categoria_trabajadore){
    $tipo_trabajadores = TipoTrabajador::select('id', 'nombre')->get();
    $condicion_trabajadores = CondicionTrabajador::select('id', 'nombre', 'tipo_trabajador_id')->get();
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "categoria_trabajadores",
      "statement" => "niew",
      "element" => $categoria_trabajadore,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    return Inertia::render('Escalafon/CategoriaTrabajadores/NuevoMostrar', compact('categoria_trabajadore', 'tipo_trabajadores', 'condicion_trabajadores'));
  }

  public function create()
  {
    $categoria_trabajadore = null;
    $tipo_trabajadores = TipoTrabajador::select('id', 'nombre')->get();
    $condicion_trabajadores = CondicionTrabajador::select('id', 'nombre', 'tipo_trabajador_id')->get();
    return Inertia::render('Escalafon/CategoriaTrabajadores/NuevoMostrar', compact('categoria_trabajadore', 'tipo_trabajadores', 'condicion_trabajadores'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'descripcion' => 'required',
      'condicion_trabajador_id' => 'required',
    ]);

    $categoria_trabajadore = new CategoriaTrabajador;
    $categoria_trabajadore->nombre = $request->nombre;
    $categoria_trabajadore->descripcion = $request->descripcion;
    $categoria_trabajadore->condicion_trabajador_id = $request->condicion_trabajador_id;

    if ($categoria_trabajadore->save()) {
      $result = ['successMessage' => 'Tipo de Periodo creado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el Tipo de Periodo'];
    }
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "categoria_trabajadores",
      "statement" => "insert",
      "element" => $categoria_trabajadore,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));

    return redirect()->route('escalafon.categoria_trabajadores.index')->with($result);
  }

  public function update(Request $request, CategoriaTrabajador $categoria_trabajadore)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'descripcion' => 'required',
      'condicion_trabajador_id' => 'required',
    ]);

    $categoria_trabajadore->nombre = $request->nombre;
    $categoria_trabajadore->descripcion = $request->descripcion;
    $categoria_trabajadore->condicion_trabajador_id = $request->condicion_trabajador_id;

    if ($categoria_trabajadore->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "categoria_trabajadores",
      "statement" => "update",
      "element" => $categoria_trabajadore,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    return redirect()->route('escalafon.categoria_trabajadores.index')->with($result);
  }

  public function destroy(CategoriaTrabajador $categoria_trabajadore){
    if ($categoria_trabajadore->delete()) {
      $result = ['successMessage' => 'Tipo de Periodo eliminado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Tipo de Periodo'];
    }

    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "categoria_tabajadores",
      "statement" => "destroy",
      "element" => $categoria_trabajadore,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $categoria_trabajadore = CategoriaTrabajador::withTrashed()->findOrFail($id);
      $categoria_trabajadore->restore();
      $result = ['successMessage' => 'Tipo de Periodo restaurado con éxito'];
      $historial_usuario = new HistorialUsuarioController;
      $historial = new Request;
      $historial_t = array(
        "nombre_tabla" => "categoria_trabajadores",
        "statement" => "destroy",
        "element" => $categoria_trabajadore,
      );
      $historial_usuario->store(json_decode(json_encode($historial_t)));
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el Tipo de Periodo'];
      \Log::warning('CategoriaTrabajadorController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
