<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Persona;
use App\Models\Ingreso;
use App\Models\LeyIngreso;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class PatrimonioConceptoController extends Controller
{
    //
  public function index(Request $request)
  {
  
  }  

  public function getPatrimonioDetalle(LeyIngreso $ingreso){
    //dd($request);
    \Log::info("asadasde".$ingreso);
    $query = LeyIngreso::join('ingresos as td', 'td.ley_ingreso_id', 'ley_ingresos.id')
    ->join('tipo_movimientos','tipo_movimientos.id','td.tipo_movimiento_id')
    ->select('ley_ingresos.descripcion as ley_descripcion','td.descripcion as ingreso_descripcion','td.monto','tipo_movimientos.descripcion as movimiento')
    ->where('ley_ingresos.id', $ingreso->id)
    ->orderBy('ley_ingresos.id', 'ASC')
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
