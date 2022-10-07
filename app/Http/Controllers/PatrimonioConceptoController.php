<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Persona;
use App\Models\Ingreso;
use App\Models\LeyIngreso;
use App\Models\DocumentoPatrimonioConcepto;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class PatrimonioConceptoController extends Controller
{
    //
  public function index(Request $request)
  {
  
  }  

  public function getPatrimonioDetalle(DocumentoPatrimonioConcepto $ingreso){
    //dd($request);
    \Log::info("asadasde".$ingreso);
    $query = DocumentoPatrimonioConcepto::join('patrimonio_conceptos as td', 'td.documento_patrimonio_concepto_id', 'documento_patrimonio_conceptos.id')
    ->join('tipo_movimientos','tipo_movimientos.id','td.tipo_movimiento_id')
    ->select('documento_patrimonio_conceptos.descripcion as ley_descripcion','td.descripcion as ingreso_descripcion','td.monto','tipo_movimientos.descripcion as movimiento')
    ->where('documento_patrimonio_conceptos.id', $ingreso->id)
    ->orderBy('documento_patrimonio_conceptos.id', 'ASC')
    ->get();
    \Log::info($query);
    return $query;
  }

  public function show(Persona $persona){
  
  }

  public function create()
  {

  }

  public function store(Request $request)
  {
 
  }

  public function update(Request $request, Persona $persona)
  {

  }

  public function destroy(Persona $persona){

  }

  public function restore($id) 
  {                   
 
  }
}
