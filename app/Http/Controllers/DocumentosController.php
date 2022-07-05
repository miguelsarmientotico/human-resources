<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class DocumentosController extends Controller 
{
  public function verDocumento($path)
  {
    try {
        \Log::warning($path);
      if($path==='null') {
        \Log::warning('existe documento+identidad');
        $path = \Storage::path('2022/test.pdf');
        \Log::warning($path);
        $content = file_get_contents($path, true);
        \Log::warning($content);
        return response($content)->withHeaders([
          'Content-Type' => mime_content_type($path)
        ]);
      }

      \Log::warning('path oficial',$path);
      $path = \Storage::path($path);
      $content = file_get_contents($path, true);
      return response($content)->withHeaders([
        'Content-Type' => mime_content_type($path)
      ]);
    } catch (\Exception $e) {
      \Log::warning('verDocumento: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
      $msg = "Ocurrió un error al descargar el documento";
      return response()->json(['status' => false, 'mensaje' => $msg]);
    }
  }

}

