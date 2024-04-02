<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Archivo;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ArchivoController extends Controller
{
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/Archivos/Listar');
    }

    $query = Archivo::where('nombre', 'like', '%' . $request->filter . '%')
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

  public function show(Archivo $archivo){
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "archivos",
      "statement" => "view",
      "element" => $archivo,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    return Inertia::render('Escalafon/Archivos/NuevoMostrar', compact('archivo'));
  }

  public function create()
  {
    $archivo = null;
    return Inertia::render('Escalafon/Archivos/NuevoMostrar', compact('archivo'));
  }

  public function store($request)
  {
    $user_id = auth()->user()->id;

    $archivo_save = new Archivo;
    $archivo_save->nombre = $request->nombre;
    $archivo_save->mime = $request->mime;
    $archivo_save->path = $request->path;
    $archivo_save->extension = $request->extension;
    $archivo_save->estado = $request->estado;
    $archivo_save->user_id = $user_id;
    $archivo_save->uploaded_at = now();
    if(isset($request->alias)){
      $archivo_save->alias = $request->alias;
    }

    if ($archivo_save->save()) {
      $result = ['successMessage' => 'Usuario creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el usuario'];
    }
    $historial_usuario = new HistorialUsuarioController;
    $historial_t = array(
      "nombre_tabla" => "archivos",
      "statement" => "insert",
      "element" => $archivo_save,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));

    return $archivo_save;
    //return redirect()->route('escalafon.archivos.index')->with($result);
  }

  public function update(Request $request, Archivo $archivo)
  {
    $input = $request->validate([
      'nombre' => 'required',
      'mime' => 'required',
      'path' => 'required',
      'ext' => 'required',
    ]);

    $archivo->nombre = $request->nombre;
    $archivo->mime = $request->mime;
    $archivo->path = $request->path;
    $archivo->ext = $request->ext;

    if ($archivo->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "archivos",
      "statement" => "update",
      "element" => $archivo,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));

    return redirect()->route('escalafon.archivos.index')->with($result);
  }

  public function destroy(Archivo $archivo){
    if ($archivo->delete()) {
      $result = ['successMessage' => 'Area eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el Area'];
    }

    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "archivos",
      "statement" => "destroy",
      "element" => $archivo,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $archivo = Archivo::withTrashed()->findOrFail($id);
      $archivo->restore();
      $result = ['successMessage' => 'Area restaurada con éxito'];
      $historial_usuario = new HistorialUsuarioController;
      $historial = new Request;
      $historial_t = array(
        "nombre_tabla" => "archivo",
        "statement" => "restore",
        "element" => $archivo,
      );
      $historial_usuario->store(json_decode(json_encode($historial_t)));
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el area'];
      \Log::warning('ArchivoController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }

  public function getNombreArchivo($documento_legajo, $descripcion, $num_doc)
  {
    return strtolower($this->eliminar_acentos($documento_legajo . '_' . $descripcion . '_' . $num_doc . '_' . now()->format('Y-M-D_H:m:s') . '.pdf'));
  }
  function eliminar_acentos($cadena)
  {
    //Reemplazamos la A y a
    $cadena = str_replace(
      array('Á', 'À', 'Â', 'Ä', 'á', 'à', 'ä', 'â', 'ª'),
      array('A', 'A', 'A', 'A', 'a', 'a', 'a', 'a', 'a'),
      $cadena
    );

    //Reemplazamos la E y e
    $cadena = str_replace(
      array('É', 'È', 'Ê', 'Ë', 'é', 'è', 'ë', 'ê'),
      array('E', 'E', 'E', 'E', 'e', 'e', 'e', 'e'),
      $cadena
    );

    //Reemplazamos la I y i
    $cadena = str_replace(
      array('Í', 'Ì', 'Ï', 'Î', 'í', 'ì', 'ï', 'î'),
      array('I', 'I', 'I', 'I', 'i', 'i', 'i', 'i'),
      $cadena
    );

    //Reemplazamos la O y o
    $cadena = str_replace(
      array('Ó', 'Ò', 'Ö', 'Ô', 'ó', 'ò', 'ö', 'ô'),
      array('O', 'O', 'O', 'O', 'o', 'o', 'o', 'o'),
      $cadena
    );

    //Reemplazamos la U y u
    $cadena = str_replace(
      array('Ú', 'Ù', 'Û', 'Ü', 'ú', 'ù', 'ü', 'û'),
      array('U', 'U', 'U', 'U', 'u', 'u', 'u', 'u'),
      $cadena
    );

    //Reemplazamos la N, n, C y c
    $cadena = str_replace(
      array('Ñ', 'ñ', 'Ç', 'ç'),
      array('N', 'n', 'C', 'c'),
      $cadena
    );

    return $cadena;
  }

  public function get($id){
    $archivo=Archivo::find($id);
    $disposition = 'inline';
    $data = Storage::get($archivo->path);
    return response($data, 200, [
        'Content-Type' => $archivo->mime,
        'Content-Disposition' => $disposition.'; filename="' . $archivo->nombre . '"',
    ]);
  }
}
