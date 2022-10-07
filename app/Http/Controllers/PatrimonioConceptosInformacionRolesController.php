<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PatrimonioConcepto;
use App\Models\TipoMovimiento;
use Inertia\Inertia;

class PatrimonioConceptosInformacionRolesController extends Controller
{
    //
    public function index(Request $request)
    {
      $ley_ingresos = PatrimonioConcepto::select('id','descripcion','monto','razon','tipo_movimiento_id','documento_patrimonio_concepto_id')->get();
      if(!$request->has('page')){
        return Inertia::render('Escalafon/RolInformacionDocumentoLegajos/NuevoMostrarEspecificoDetalle', compact('patrimonio_concepto'));
      }
      $query = PatrimonioConcepto::where('descripcion', 'like', '%' . $request->filter . '%')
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
}
