<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Turno;
use App\Models\Inscripcion;
use App\Models\ProcesoFaseAula;
use App\Models\AdmisionEscuela;
use Inertia\Inertia;
use App\Notifications\TurnosAgotados;
use Illuminate\Support\Facades\Hash;

class TurnoController extends Controller
{
    public function index(Request $request)
    {
        if(!$request->has('page')){
            return Inertia::render('Admin/Turnos/Listar');
        }

        // $query = \DB::table('turnos')
        //     ->select('id','descripcion','hora_inicio','hora_fin','estado')
        //     ->where('descripcion', 'like', '%' . $request->filter . '%'); 
        $query = Turno::where('descripcion', 'like', '%' . $request->filter . '%'); 
            
        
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

    public function show(Turno $turno){
        return Inertia::render('Admin/Turnos/NuevoMostrar', compact('turno'));
    }
    
    public function create()
    {
        $turno = null;
        return Inertia::render('Admin/Turnos/NuevoMostrar', compact('turno'));
    }

    public function store(Request $request)
    {
        $input = $request->validate([
            'descripcion' => 'required',
            'hora_inicio' => 'required',
            'hora_fin' => 'required',
        ]);

        $turno = new Turno;
        $turno->descripcion = $request->descripcion;
        $turno->hora_inicio = $request->hora_inicio;
        $turno->hora_fin = $request->hora_fin;

        if ($turno->save()) {
            $result = ['successMessage' => 'Turno creado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo crear el Turno'];
        }

        return redirect()->route('admin.turnos.index')->with($result);
    }

    public function update(Request $request, Turno $turno)
    {
        $input = $request->validate([
            'descripcion' => 'required',
            'hora_inicio' => 'required',
            'hora_fin' => 'required',
        ]);

        $turno->descripcion = $request->descripcion;
        $turno->hora_inicio = $request->hora_inicio;
        $turno->hora_fin = $request->hora_fin;
        $turno->estado = $request->estado;

        if ($turno->update()) {
            $result = ['successMessage' => 'Actualizado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo actualizar'];
        }

        return redirect()->route('admin.turnos.index')->with($result);
    }

    public function destroy(Turno $turno){
        if ($turno->delete()) {
            $result = ['successMessage' => 'Turno eliminado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo eliminar el Turno'];
        }

        return redirect()->back()->with($result);
    }

    public function restore($id) 
    {                   
        try {
            $turno = Turno::withTrashed()->findOrFail($id);
            $turno->restore();
            $result = ['successMessage' => 'Turno restaurado con éxito'];
        }
        catch(\Exception $e) {
            $result = ['errorMessage' => 'No se pudo restaurar el Turno'];
            \Log::warning('TurnoController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
        }        

        return redirect()->back()->with($result);
    }

    public function cambiarTurno(Request $request)
    {
        $validated = $request->validate([
            'inscripcion' => 'required',
            'turno' => 'required',
        ]);
        
        $inscripcion = Inscripcion::find($request->inscripcion);
        $escuela = AdmisionEscuela::where('nues', $inscripcion->nues)->first();
        $grupo_nuevo = ProcesoFaseAula::where('turno_id', $request->turno)
            ->where(\DB::raw('capacidad'), '<', \DB::raw('capacidad_maxima'))
            ->where('proceso_fase_aulas.area_id', $escuela->admision_area)
            ->orderBy('id', 'ASC')
            ->first();
        $grupo_anterior = ProcesoFaseAula::find($inscripcion->proceso_fase_aula_id);

        if($grupo_nuevo){
            $grupo_nuevo->capacidad += 1;
            $grupo_anterior->capacidad -= 1;
            $grupo_nuevo->save();
            $grupo_anterior->save();

            $inscripcion->proceso_fase_aula_id = $grupo_nuevo->id;
            $inscripcion->save();

            $msg = 'Se realizó el cambio de turno exitosamente.';
            $status = true;

            //Verificar si aun quedan cupos en tal turno para notificar al supervisor
            $grupo_libre = ProcesoFaseAula::where('turno_id', $request->turno)
                ->where(\DB::raw('capacidad'), '<', \DB::raw('capacidad_maxima'))
                ->where('proceso_fase_aulas.area_id', $escuela->admision_area)
                ->first();
                
            if(!$grupo_libre){
                $supervisores = Operador::with('user')->where('is_supervisor', true)->whereNull('deleted_at')->get();
                foreach($supervisores as $s){
                    $s->user->notify(new TurnosAgotados($request->turno, $grupo_libre->area->descripcion));
                }
            }
        } else {
            $msg = 'Se acabaron los cupos para el turno seleccionado.';
            $status = false;
        }
        return response()->json(['mensaje' => $msg, 'status' => $status]);
    }
}
