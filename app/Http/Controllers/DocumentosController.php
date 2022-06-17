<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class DocumentosController extends Controller 
{
  public function verDocumento($path)
  {
    try {
      if($path===null) {
        \Log::warning('existe documento+identidad');
        $path = \Storage::path('2022/test.pdf');
        $content = file_get_contents($path, true);
        return response($content)->withHeaders([
          'Content-Type' => mime_content_type($path)
        ]);
      }
      \Log::info("aaa".$documento_identidad);
      $path = \Storage::path($path);
      $content = file_get_contents($path, true);
      return response($content)->withHeaders([
        'Content-Type' => mime_content_type($path)
      ]);
    } catch (\Exception $e) {
      $msg = "Ocurrió un error al descargar el documento";
      return response()->json(['status' => false, 'mensaje' => $msg]);
    }
  }

}

