<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LeyIngreso;
use App\Models\DocumentoPatrimonioConcepto;
use App\Models\PatrimonioConcepto;
use App\Models\TipoMovimiento;
use Inertia\Inertia;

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
    $tipo_movimiento = TipoMovimiento::select('id as value', 'descripcion as text')->get();
    \Log::info("Tipo Movimiento".$tipo_movimiento);
    return Inertia::render('Escalafon/LeyMontos/NuevoMostrar', compact('ley_ingreso', 'patrimonio_concepto','tipo_movimiento'));
  }

  public function create()
  {
    $ley_ingreso = null;
    $patrimonio_concepto = null;
    $tipo_movimiento = TipoMovimiento::select('id as value', 'descripcion as text')->get();
    return Inertia::render('Escalafon/LeyMontos/NuevoMostrar', compact('ley_ingreso', 'patrimonio_concepto','tipo_movimiento'));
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
  public function registrarLeyIngresos(Request $request)
  {
    // \Log::info("entre");
    $newData = $request->all();
    $form = json_decode($newData['documentoPatrimonioForm']);
    $form_patrimonio_concepto = json_decode($newData['patrimonioForm']);
    try {
      //\DB::beginTransaction();
      // \Log::info("aqui");
      $documento_patrimonio = new DocumentoPatrimonioConcepto;
      $documento_patrimonio->descripcion = $form->descripcion;
      $documento_patrimonio->enlace_documento = $form->enlace_documento;
      $documento_patrimonio->nivel =$form->nivel;
      $documento_patrimonio->save();
    //  if($form_patrimonio_concepto[0]->id == null){
          foreach($form_patrimonio_concepto as $data){      
                \Log::info("tipo movimiento ".$data->tipo_movimiento_id);
               $patrimonio_concepto = new PatrimonioConcepto;
               $patrimonio_concepto->descripcion = $data->descripcion;
               $patrimonio_concepto->monto = $data->monto;
               $patrimonio_concepto->razon = $data->razon;
               $patrimonio_concepto->tipo_movimiento_id = $data->tipo_movimiento_id;
               $patrimonio_concepto->documento_patrimonio_concepto_id = $documento_patrimonio->id;
               $patrimonio_concepto->save();
              // \Log::info("Registrado");
          }
      //}
      // \DB::commit();
      $msg = "Patrimonio Concepto registrado exitosamente!";
      return response()->json(['status' => true, 'mensaje' => $msg, 'documento_patrimonio_id' => $documento_patrimonio->id]);

  } catch (\Exception $e) {
      \DB::rollBack();
      $msg = "No se pudo registrar el Personal.";
      return response()->json(['status' => false, 'mensaje' => $msg, 'documento_patrimonio->id' => null]);
  }
    // \Log::info("Ley ".$form->descripcion);
    // \Log::info("Lista ".$form1[1]->descripcion);
  }

  public function actualizarLeyIngresos(Request $request){ 
    $this->validate($request, [
      "patrimonioForm" => 'required',
      "documentoPatrimonioForm" => 'required',
    ]);
    $newData = $request->all();
    $form = json_decode($newData['documentoPatrimonioForm']);
    $form_patrimonio_concepto = json_decode($newData['patrimonioForm']);
    try {
      $documento_patrimonio = DocumentoPatrimonioConcepto::find($form->id);
      $documento_patrimonio->descripcion = $form->descripcion;
      $documento_patrimonio->enlace_documento = $form->enlace_documento;
      $documento_patrimonio->nivel =$form->nivel;
      $documento_patrimonio->update();
      // dd($form_patrimonio_concepto);
      foreach($form_patrimonio_concepto as $data){      
        if($data->id != null){
          $patrimonio_concepto = PatrimonioConcepto::find($data->id);
          $patrimonio_concepto->descripcion = $data->descripcion;
          $patrimonio_concepto->monto = $data->monto;
          $patrimonio_concepto->razon = $data->razon;
          $patrimonio_concepto->tipo_movimiento_id = $data->tipo_movimiento_id;
          $patrimonio_concepto->documento_patrimonio_concepto_id = $documento_patrimonio->id;
          $patrimonio_concepto->update(); 
        }
        if($data->id == null){
          $patrimonio_concepto = new PatrimonioConcepto;
          $patrimonio_concepto->descripcion = $data->descripcion;
          $patrimonio_concepto->monto = $data->monto;
          $patrimonio_concepto->razon = $data->razon;
          $patrimonio_concepto->tipo_movimiento_id = $data->tipo_movimiento_id;
          $patrimonio_concepto->documento_patrimonio_concepto_id = $documento_patrimonio->id;
          $patrimonio_concepto->save();
        }
      }

      $msg = "Patrimonio Concepto actualizado exitosamente!";
      return response()->json(['status' => true, 'mensaje' => $msg, 'documento_patrimonio_id' => $documento_patrimonio->id]);

    } catch (\Exception $e) {
      \DB::rollBack();
      \Log::warning('LeyIngreso, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
      $msg = "No se pudo actualizar el Personal.";
      return response()->json(['status' => false, 'mensaje' => $msg, 'documento_patrimonio->id' => null]);
    }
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
