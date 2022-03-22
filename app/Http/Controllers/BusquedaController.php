<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;
use App\Models\DocumentoIdentidad;
use App\Models\Persona;
use App\Models\TipoDocumento;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BusquedaController extends Controller
{
  public function index(Request $request)
  {
    if(!$request->has('page')){
      return Inertia::render('Escalafon/Busqueda/Busqueda');
    }
  }  
  
  public function search(Request $request)
  {
      
      Log::info("Envio correcto");

      // $request->validate([
      //     'proceso_fase_id' => 'integer|nullable',
      //     'field' => 'required|string',
      //     'keywords' => 'required|string',
      // ]);

      switch ($request->field) {
          case 'ndoc':
              $searchField = 'documento_identidades.numero_documento';
              break;

          case 'nombre_completo':
                  $searchField = Persona::raw("UPPER(CONCAT(personas.apellido_paterno, ' ', personas.apellido_materno,' ',personas.nombres ))");
                  // $user = User::where(\DB::raw("UPPER(CONCAT(fathername, ' ', mothername,' ',firstname ))"), 'like', '%' . strtoupper($request->keywords) . '%')->first();
                  // \Log::info($user);
                  
              break;
          // case 'email':
          //     $searchField = 'users.email';
          //     $user = User::where('email',$request->keywords)->first();
             
          //     break;
          // case 'codigo_web':
          //     $searchField = 'inscripciones.codigo_web';
          //     $inscripcion = Inscripcion::where('codigo_web',$request->keywords)->first();
          //     $postulante = Postulante::where('id',$inscripcion->postulante_id)->first();
          //     $user = User::where('id',$postulante->user_id)->first();
              
          //     break;
          default:
              $searchField = 'users.ndoc';
              break;
      }        

      $query = \DB::table('documento_identidades')
      ->join('personas', 'documento_identidades.persona_id', '=', 'personas.id')
      ->join('tipo_documentos', 'documento_identidades.tipo_documento_id', '=', 'tipo_documentos.id')
      ->select(
          'tipo_documentos.descripcion as documento',
          'documento_identidades.numero_documento as ndoc',
          \DB::raw("CONCAT(personas.apellido_paterno, ' ', personas.apellido_materno, ', ' , personas.nombres ) as nombre"),
          'personas.nacionalidad',
          'personas.celular',
          'personas.id',
      )->whereNull("documento_identidades.deleted_at")
       ->where($searchField, 'ilike', '%' . $request->keywords . '%')
       ->where('documento_identidades.tipo_documento_id', 'ilike', '1')
       ->get();

      // \Log::info($query->get());
      // $postulantes = $query->orderBy('nombre')
      //             ->groupBy('tipo_documentos.descripcion as documento', 'documento_identidades.numero_documento', 'personas.apellido_paterno', 'personas.apellido_materno', 'personas.nacionalidad', 'personas.celular')
      //             ->get();

      return $query;
  }
}
