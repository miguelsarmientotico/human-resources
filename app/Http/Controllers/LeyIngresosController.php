<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LeyIngreso;
use App\Models\DocumentoPatrimonioConcepto;
use App\Models\PatrimonioConcepto;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class LeyIngresosController extends Controller
{
  public function index(Request $request)
  {
    $ley_ingresos = DocumentoPatrimonioConcepto::select('id', 'descripcion', 'enlace_documento')->get();
    if(!$request->has('page')){
      return Inertia::render('Escalafon/LeyMontos/Listar', compact('ley_ingresos'));
    }
    $query = DocumentoPatrimonioConcepto::where('descripcion', 'like', '%' . $request->filter . '%')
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

  public function show(DocumentoPatrimonioConcepto $ley_ingreso){
    // dd($ley_ingreso->toArray());
    $patrimonio_concepto = PatrimonioConcepto::where('documento_patrimonio_concepto_id', $ley_ingreso->id)->get();
    
    return Inertia::render('Escalafon/LeyMontos/NuevoMostrar', compact('ley_ingreso', 'patrimonio_concepto'));
  }

  public function create()
  {
    $ley_ingreso = null;
    return Inertia::render('Escalafon/LeyMontos/NuevoMostrar', compact('ley_ingreso'));
  }

  public function store(Request $request)
  {

    $input = $request->validate([
      'descripcion' => 'required',
    ]);

    $ley_ingreso = new DocumentoPatrimonioConcepto;
    $ley_ingreso->descripcion = $request->descripcion;
    $ley_ingreso->enlace_documento = $request->enlace_documento;

    if ($ley_ingreso->save()) {
      $result = ['successMessage' => 'LeyIngreso creada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo crear el LeyIngreso'];
    }

    return redirect()->route('escalafon.ley_ingresos.index')->with($result);
  }

  public function update(Request $request, DocumentoPatrimonioConcepto $ley_ingreso)
  {
    $input = $request->validate([
      'descripcion' => 'required',
    ]);

    $ley_ingreso->descripcion = $request->descripcion;
    $ley_ingreso->enlace_documento = $request->enlace_documento;

    if ($ley_ingreso->update()) {
      $result = ['successMessage' => 'Actualizado con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo actualizar'];
    }

    return redirect()->route('escalafon.ley_ingresos.index')->with($result);
  }

  public function destroy(DocumentoPatrimonioConcepto $ley_ingreso){
    if ($ley_ingreso->delete()) {
      $result = ['successMessage' => 'LeyIngreso eliminada con éxito'];
    } else {
      $result = ['errorMessage' => 'No se pudo eliminar el LeyIngreso'];
    }

    return redirect()->back()->with($result);
  }

  public function restore($id) 
  {                   
    try {
      $ley_ingreso = DocumentoPatrimonioConcepto::withTrashed()->findOrFail($id);
      $ley_ingreso->restore();
      $result = ['successMessage' => 'LeyIngreso restaurada con éxito'];
    }
    catch(\Exception $e) {
      $result = ['errorMessage' => 'No se pudo restaurar el LeyIngreso'];
      \Log::warning('LeyIngreso@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
    }        

    return redirect()->back()->with($result);
  }
}
