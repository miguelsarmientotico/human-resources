<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\BiometricoTemp;

class BiometricoTempController extends Controller
{
    public function index(Request $request)
    {
        if(!$request->has('page')){
            return Inertia::render('Control/Biometricos/Listar');
          }
      
          $query = BiometricoTemp::where('id', 'like', '%' . $request->filter . '%')
            ->orderBy('id', 'ASC');
      
          $sortby = $request->sortby;
      
          if ($sortby && !empty($sortby)) {                        
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
          }     
      
          return $query->paginate($request->size);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $biometrico = null;
        return Inertia::render('Control/Biometricos/NuevoMostrar', compact('biometrico'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        
        /* $request->validate([
            'hora_inicio' => 'required',
            'hora_fin' => 'required',
            'fecha' => 'required',
            'informacion_rol_id' => 'required',
        ]); */
        $biometrico = new BiometricoTemp;
        $biometrico->numero_documento = $request->numero_documento;
        $biometrico->fecha_hora = $request->fecha . ' ' . $request->hora;
        $biometrico->tipo = $request->tipo;
        $biometrico->user_id = \Auth::id();
        if ($biometrico->save()) {
            $result = ['successMessage' => 'Biometrico creado con éxito'];
        } else {
        $result = ['errorMessage' => 'No se pudo registrar la biometrico'];
        }
        return redirect()->route('control.biometricos.index')->with($result);
        
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\BiometricoTemp  $biometrico
     * @return \Illuminate\Http\Response
     */
    public function show($biometrico)
    {
        $biometrico = BiometricoTemp::find($biometrico);
        
        return Inertia::render('Control/Biometricos/NuevoMostrar', compact('biometrico'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\BiometricoTemp  $biometrico
     * @return \Illuminate\Http\Response
     */
    public function edit(BiometricoTemp $biometrico)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Models\BiometricoTemp  $biometrico
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, BiometricoTemp $biometrico)
    {
        $biometrico->numero_documento;
        $biometrico->fecha_hora = $request->fecha_hora;
        $biometrico->tipo = $request->tipo;
        $biometrico->user_id = \Auth::id();

        if ($biometrico->update()) {
        $result = ['successMessage' => 'Actualizado con éxito'];
        } else {
        $result = ['errorMessage' => 'No se pudo actualizar'];
        }

        return redirect()->route('control.biometricos.index')->with($result);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\BiometricoTemp  $biometrico
     * @return \Illuminate\Http\Response
     */
    public function destroy(BiometricoTemp $biometrico)
    {
        if ($biometrico->delete()) {
            $result = ['successMessage' => 'Biometrico eliminada con éxito'];
          } else {
            $result = ['errorMessage' => 'No se pudo eliminar la Biometrico'];
          }
      
          return redirect()->back()->with($result);
    }

    public function restore($id) 
    {                   
        try {
        $biometrico = BiometricoTemp::withTrashed()->findOrFail($id);
        $biometrico->restore();
        $result = ['successMessage' => 'Biometrico restaurada con éxito'];
        }
        catch(\Exception $e) {
        $result = ['errorMessage' => 'No se pudo restaurar la Biometrico'];
        \Log::warning('BiometricoTempController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
        }        

        return redirect()->back()->with($result);
    }
    public function procesar(){
        
    }
    public function uploadBiometricoTemp(Request $request)
    {
        try {
            DB::beginTransaction();
            $txt_file = fopen($request->archivo,'r');
            $a = 1;
            while ($line = fgets($txt_file)) {
                $rows = preg_split("/\t+/", $line);
                //$rows = explode(',', $line);
                if(count($rows) > 2){
                    $registro_biometrico = new BiometricoTemp;
                    $registro_biometrico->numero_documento = $rows[0];
                    $registro_biometrico->fecha_hora = $rows[1];
                    $registro_biometrico->tipo = $rows[2];
                    $registro_biometrico->user_id = \Auth::id();
                    $registro_biometrico->save();
                }
                DB::commit();
                $a++;
            }
            fclose($txt_file);
            DB::commit();
            $result = ['successMessage' => 'Datos subidos con éxito'];
            return redirect()->route('control.biometricos.index')->with($result);
        } catch (\Exception $e) {   
            DB::rollBack();         
            $result = ['errorMessage' => 'Se ha producido un error, vuelve a intentarlo más tarde', 'error' => true];
            \Log::error('BiometricoTempController@deleteAsesor, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
        }
    }
    
}
