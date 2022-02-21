<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoCategoria;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TipoCategoriaController extends Controller
{
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/TipoCategorias/Listar');
    }

    $query = TipoCategoria::where('descripcion', 'like', '%' . $request->filter . '%')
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

  public function show(TipoCategoria $tipo_categoria){
    return Inertia::render('Escalafon/TipoCategorias/NuevoMostrar', compact('tipo_categoria'));
  }

  public function create()
  {
    $tipo_categoria = null;
    return Inertia::render('Escalafon/TipoCategorias/NuevoMostrar', compact('tipo_categoria'));
  }

  public function store(Request $request)
  {
    $input = $request->validate([
      'descripcion' => 'required',
    ]);

    $tipo_categoria = new TipoCategoria;
    $tipo_categoria->descripcion = $request->descripcion;

    if ($tipo_categoria->save()) {
      $result = ['successMessage' => 'Tipo de Categoria creado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el Tipo de Categoria'];
    }

    return redirect()->route('escalafon.tipo_categorias.index')->with($result);
  }

  public function update(Request $request, TipoCategoria $tipo_categoria)
  {
    $input = $request->validate([
      'descripcion' => 'required',
    ]);

    $tipo_categoria->descripcion = $request->descripcion;

    if ($tipo_categoria->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('escalafon.tipo_categorias.index')->with($result);
  }

  public function destroy(TipoCategoria $tipo_categoria){
    if ($tipo_categoria->delete()) {
      $result = ['successMessage' => 'Tipo de Categoria eliminado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Tipo de Categoria'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $tipo_categoria = TipoCategoria::withTrashed()->findOrFail($id);
      $tipo_categoria->restore();
      $result = ['successMessage' => 'Tipo de Categoria restaurado con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el Tipo de Categoria'];
      \Log::warning('TipoCategoriaController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
