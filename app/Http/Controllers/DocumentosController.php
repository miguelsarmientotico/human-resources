<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Archivo;
use App\Models\Persona;
use App\Models\DocumentoIdentidad;

class DocumentosController extends Controller 
{
  public function verDocumento($id)
  {
    \Log::warning("el path de documento".$id);
    try {
      \Log::warning($id);
      if($id==='null') {
        \Log::warning('existe documento+identidad');
        $path = \Storage::path('public/null.pdf');
        \Log::warning($path);
        $content = file_get_contents($path, true);
        \Log::warning($content);
        return response($content)->withHeaders([
          'Content-Type' => mime_content_type($path)
        ]);
      }
      
      $archivo= Archivo::select('*')
        ->where('id', $id)
        ->first();
      \Log::warning("el path si existe");
      $path = \Storage::path($archivo->path);
      \Log::warning("el path es".mime_content_type($path));
      $content = file_get_contents($path, true);
      return response($content)->withHeaders([
        'Content-Type' => 'application/pdf'
        //'Content-Type' => mime_content_type($path)
      ]);
    } catch (\Exception $e) {
      $path = \Storage::path('public/error.pdf');
      \Log::warning($path);
      $content = file_get_contents($path, true);
      \Log::warning($content);
      return response($content)->withHeaders([
        'Content-Type' => mime_content_type($path)
      ]);
      //\Log::warning('verDocumento: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
      //$msg = "Ocurrió un error al descargar el documento";
      //return response()->json(['status' => false, 'mensaje' => $msg]);
    }
  }
  public function buscarDocumentoIdentidad($numero_dni){
     
    $busqueda_dni = DocumentoIdentidad::where('numero_documento',$numero_dni)->first();
    $encontro = $busqueda_dni ? "true":"false";
    if($encontro){
      $info_persona =  Persona::join('documento_identidades','documento_identidades.persona_id','personas.id')
      ->where('documento_identidades.numero_documento',$numero_dni)->first();
    }else{
      $persona = null;
    }
    $result=['dniEncontrado'=>$encontro,'persona'=>$info_persona];

    return $result;
  }



}

