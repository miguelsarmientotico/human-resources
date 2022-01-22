<?php

namespace App\Http\Controllers;

use App\Models\Concepto;
use Illuminate\Http\Request;
use App\Models\ConceptoMonto;
use App\Models\ConceptoCaja;
use App\Models\Proceso;
use App\Models\TipoExtraordinario;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class ConceptoMontoController extends Controller
{
    public function index(Request $request)
    {
        if(!$request->has('page')){
            return Inertia::render('Admin/ConceptoMontos/Listar');
        }

        // $query = \DB::table('concepto_montos as c')
        //     ->join('procesos as p', 'p.id', '=', 'c.proceso_id')
        //     ->leftJoin('tipo_extraordinarios as te', 'te.id', '=', 'c.tipo_postulante')
        //     ->join('conceptos as co', 'co.id', '=', 'c.concepto_id')
        //     ->select('p.descripcion as proceso', 'te.descripcion as tipo_post', 'co.nombre as concepto', 'c.*')
            
        
        $query =ConceptoMonto::with('proceso','concepto','tipo_extraordinario','concepto_caja')
                            ->whereHas('concepto', function ($query) use($request){
                               $query->where('nombre','like', '%' . $request->filter . '%'); 
                            })->orderBy('proceso_id','ASC')
                            ->orderBy('tipo_postulante','ASC')
                            ->orderBy('tipo_colegio','ASC')
                            ->orderBy('concepto_id','ASC');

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

    public function show(ConceptoMonto $concepto_monto){
        $procesos=Proceso::select('id as value', 'descripcion as text')
                            ->orderBy('descripcion', 'asc')
                            ->get();

        $conceptos=Concepto::select('id as value', 'nombre as text')
                            ->orderBy('nombre', 'asc')
                            ->get();

        $tipos_extraordinario=TipoExtraordinario::select('id as value', 'descripcion as text')
                            ->where('estado',true)
                            ->get();
        $conceptos_caja= ConceptoCaja::select('codigo as value', 'descripcion as text')
                            ->where('admision',true)
                            ->where('estado',true)
                            ->orderBy('descripcion','ASC')
                            ->get();

        return Inertia::render('Admin/ConceptoMontos/NuevoMostrar', compact('concepto_monto','procesos','conceptos','tipos_extraordinario','conceptos_caja'));
    }
    
    public function create()
    {
        $concepto_monto = null;
        $procesos=Proceso::select('id as value', 'descripcion as text')
                            ->orderBy('descripcion', 'asc')
                            ->get();

        $conceptos=Concepto::select('id as value', 'nombre as text')
                            ->orderBy('nombre', 'asc')
                            ->get();

        $tipos_extraordinario=TipoExtraordinario::select('id as value', 'descripcion as text')
                                                    ->where('estado',true)
                                                    ->get();

        $conceptos_caja= ConceptoCaja::select('id as value', 'descripcion as text')
                                                    ->where('estado',true)
                                                    ->where('admision',true)
                                                    ->get();

        return Inertia::render('Admin/ConceptoMontos/NuevoMostrar', compact('concepto_monto','procesos','conceptos','tipos_extraordinario','conceptos_caja'));
    }

    public function store(Request $request)
    {
        $input = $request->validate([
            'proceso_id' => 'required',
            //'tipo_colegio' => 'required',
            //'tipo_postulante'=> 'required',
            'concepto_id' => 'required',
            'concepto_caja_id' => 'required',
            'monto' => 'required',
            //'estado' => 'required',
        ]);

        $concepto_monto = new ConceptoMonto;
        $concepto_monto->proceso_id = $request->proceso_id;
        $concepto_monto->tipo_postulante = $request->tipo_postulante;
        $concepto_monto->tipo_colegio = $request->tipo_colegio;
        $concepto_monto->concepto_id = $request->concepto_id;
        $concepto_monto->concepto_caja_id = $request->concepto_caja_id;
        $concepto_monto->monto = $request->monto;
        //$concepto_monto->estado = $request->estado;

        if ($concepto_monto->save()) {
            $result = ['successMessage' => 'Concepto monto creado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo crear el Concepto Monto'];
        }

        return redirect()->route('admin.concepto_montos.index')->with($result);
    }

    public function update(Request $request, ConceptoMonto $concepto_monto)
    {
        $request->validate([
            'proceso_id' => 'required',
            //'tipo_colegio' => 'required',
            'concepto_id' => 'required',
            'concepto_caja_id' => 'required',
            'monto' => 'required',
            //'estado' => 'required',
        ]);

        $concepto_monto->proceso_id = $request->proceso_id;
        $concepto_monto->tipo_postulante = $request->tipo_postulante;
        $concepto_monto->tipo_colegio = $request->tipo_colegio;
        $concepto_monto->concepto_id = $request->concepto_id;
        $concepto_monto->concepto_caja_id = $request->concepto_caja_id;
        $concepto_monto->monto = $request->monto;
        $concepto_monto->estado = $request->estado;

        if ($concepto_monto->update()) {
            $result = ['successMessage' => 'Actualizado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo actualizar'];
        }

        return redirect()->route('admin.concepto_montos.index')->with($result);
    }

    public function destroy(ConceptoMonto $concepto_monto){
        if ($concepto_monto->delete()) {
            $result = ['successMessage' => 'Concepto Monto eliminado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo eliminar el Concepto Monto'];
        }

        return redirect()->back()->with($result);
    }

    public function restore($concepto_monto_id) 
    {                   
        try {
            $concepto_monto = ConceptoMonto::withTrashed()->findOrFail($concepto_monto_id);
            $concepto_monto->restore();
            $result = ['successMessage' => 'Concepto Monto restaurada con éxito'];
        }
        catch(\Exception $e) {
            $result = ['errorMessage' => 'No se pudo restaurar el Concepto Monto'];
            \Log::warning('ConceptoMontoController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
        }        

        return redirect()->back()->with($result);
    }
}