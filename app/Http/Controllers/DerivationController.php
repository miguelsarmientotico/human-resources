<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\DerivarRequest;
use App\Derivation;
use App\Historia;
use Inertia\Inertia;

class DerivationController extends Controller
{
    public function index(Request $request)
    {
        if(!$request->has('page')){
            return Inertia::render('Admin/Validaciones/index');
        }

        $query = \DB::table('inscripciones')
            ->where('nombre', 'like', '%' . $request->filter . '%')->all(); 
        
        $sortby = $request->sortby;

        if ($sortby && !empty($sortby)) {                        
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
        }
        /*else {
            $query = $query->withTrashed();
        }  */      

        return $query->paginate($request->size);
    } 

    // Deriva una historia de una especialidad a otra
    public function derivar(DerivarRequest $request)
    {
        $data = $request->validated();
        $data['esp_rem_id'] = \Auth::user()->especialidad_id;
        $historia = \App\Historia::findOrFail($data['historia_id']);
        if($historia->condition != 'available' && $historia->condition != 'created'){
            return response()->json(['error' => true, 'msg' => 'La historia no esta disponible'],401);
        }
        \DB::table('derivations')->where('historia_id', $data['historia_id'])->where('latest', true)->update(['latest' => false]);
        \DB::table('historias')->where('id', $data['historia_id'])->update(['condition' => 'derived']);
        $derivacion = Derivation::create($data);
        
        return $derivacion;
    }

    //public function derivar_atendido(DerivarRequest $request)
    public function derivar_atendido(Request $request)
    {
        $request->validate([
            'historia_id' => 'required|integer',
            'esp_dest_id' => 'required|integer',
            'sent_id' => 'sometimes|nullable|integer',
            'observation' => 'sometimes|nullable|string',
            'conclusion' => 'required|string|max:100',
        ]);
        /*if(!$request->has('conclusion')){
            return response()->json(['conclusion' => 'El campo conclusión es requerido'], 422);
        }*/

        $derivation = new Derivation();
        $data = $request->only($derivation->getFillable());

        $data['esp_rem_id'] = \Auth::user()->especialidad_id;
        
        if(!empty($data['sent_id'])){
            \DB::table('derivations')->where('id', $request->sent_id)->update(['latest' => false]);
        }

        $historia = Historia::find($data['historia_id']);
        
        // La ultima consulta
        $consulta = \DB::table('consultas')->where('historia_id', $data['historia_id'])->where('condicion', '!=', 'F')->first();
        /*if(!$consulta || $consulta->interno_id != $interno->id){
            return response()->json(['error' => true, 'msg' => 'No tiene permitido cerrar la consulta'],403);
        }*/

        $affected = \DB::table('consultas')->where('id',$consulta->id)->update([
            'condicion' => 'F',
            'conclusion' => $request->conclusion,
            'concluded_at' => now()
        ]);

        if($affected){
            $historia->n_atenciones += 1;
        }

        $historia->n_atenciones += 1;
        $historia->condition = 'derived';   // dado que se esta derivando
        $historia->save();

        $derivacion = Derivation::create($data);

        return $derivacion;
    }

    public function get_pool_consultas($especialidad_id){
        if(!is_numeric($especialidad_id)){
            return response()->json(['error' => true], 500);
        }

        //$derivations = Derivation::where('esp_dest_id', $especialidad_id)->whereNull('user_id')->get();
        $derivations = \DB::table('derivations')
                            ->join('historias', 'historias.id','=','derivations.historia_id')
                            ->join('pacientes', 'pacientes.id', '=', 'historias.paciente_id')
                            ->select('pacientes.id as paciente_id', \DB::raw("CONCAT(nombres,' ',apellidos) as apn"), 'dni', 'edad', 'sexo', 'telefono', 'correo', 'telefono_alternativo', 'derivations.id as derivation_id', 'derivations.created_at', 'derivations.observation', 'derivations.esp_rem_id', 'derivations.historia_id', 'historias.codigo as num_historia', 'historias.condition', 'historias.n_atenciones')
                            ->where('derivations.esp_dest_id', $especialidad_id)
                            ->whereNull('derivations.user_id')
                            ->where('derivations.latest', true)
                            ->orderBy('derivations.created_at', 'asc')
                            ->get();
        return $derivations;
    }

    public function get_my_consultas()
    {
        $interno = \Auth::user();
        $derivations = \DB::table('derivations')
                            ->join('historias', 'historias.id','=','derivations.historia_id')
                            ->join('pacientes', 'pacientes.id', '=', 'historias.paciente_id')
                            ->select('pacientes.id as paciente_id', \DB::raw("CONCAT(nombres,' ',apellidos) as apn"), 'dni', 'edad', 'sexo', 'telefono', 'correo', 'telefono_alternativo', 'derivations.id as derivation_id', 'derivations.created_at', 'derivations.observation', 'derivations.esp_rem_id', 'derivations.historia_id', 'historias.codigo as num_historia', 'historias.condition', 'historias.n_atenciones')
                            ->where('derivations.user_id', $interno->id)
                            ->where('derivations.latest', true)
                            ->where('historias.condition', 'accepted')
                            ->orderBy('derivations.created_at', 'asc')
                            ->get();
        return $derivations;
    }

    // Consultas enviadas al medico monitor/rescate para su revision
    public function get_consultas_inrevision()
    {
        $interno = \Auth::user();
        $derivations = \DB::table('derivations')
                            ->join('historias', 'historias.id','=','derivations.historia_id')
                            ->join('pacientes', 'pacientes.id', '=', 'historias.paciente_id')
                            ->join('consultas', 'consultas.historia_id', '=', 'historias.id')
                            ->leftJoin('monitores', 'monitores.id', '=', 'consultas.monitor_id')
                            ->leftJoin('users', 'users.id', '=', 'monitores.id')
                            ->select('pacientes.id as paciente_id', \DB::raw("CONCAT(nombres,' ',apellidos) as apn"), 'pacientes.dni', 'edad', 'sexo', 'telefono', 'telefono_alternativo', 'derivations.id as derivation_id', 'derivations.created_at', 'derivations.observation', 'derivations.esp_rem_id', 'derivations.historia_id', 'historias.codigo as num_historia', 'historias.condition', 'historias.n_atenciones', 'users.name as monitor', 'historias.updated_at')
                            ->where('derivations.user_id', $interno->id)
                            ->where('derivations.latest', true)
                            ->whereIn('historias.condition', ['inrevision','monitored','revised', 'observed', 'fixed'])
                            ->where('consultas.condicion', '!=', 'F')
                            ->orderBy('derivations.created_at', 'asc')                            
                            ->get();
        return $derivations;
    }

    public function get_consultas_internos($especialidad_id)
    {
        $user = \Auth::user();
        if(!$especialidad_id || empty($user->monitor) || $user->especialidad_id != $especialidad_id){
            return response()->json(['error' => true], 403);
        }

        $derivations = \DB::table('derivations')
                            ->join('historias', 'historias.id','=','derivations.historia_id')
                            ->join('pacientes', 'pacientes.id', '=', 'historias.paciente_id')
                            ->join('consultas', 'consultas.historia_id', '=', 'historias.id')
                            ->join('internos', 'internos.id', '=', 'consultas.interno_id')
                            ->join('users', 'users.id', '=', 'internos.id')
                            ->select('pacientes.id as paciente_id', \DB::raw("CONCAT(nombres,' ',apellidos) as apn"), 'pacientes.dni', 'edad', 'sexo', 'telefono', 'telefono_alternativo', 'derivations.id as derivation_id', 'derivations.created_at', 'derivations.observation', 'derivations.esp_rem_id', 'derivations.historia_id', 'historias.codigo as num_historia', 'historias.condition', 'historias.n_atenciones', 'users.name as interno', 'consultas.id as consulta_id', 'consultas.diagnostico', 'historias.n_atenciones', 'users.name as interno', 'consultas.id as consulta_id', 'consultas.diagnostico', 'historias.updated_at')
                            ->where('derivations.esp_dest_id', $especialidad_id)
                            ->where('derivations.latest', true)
                            ->where('historias.condition', 'inrevision')
                            ->where('consultas.condicion','!=','F')
                            //->orderBy('derivations.created_at', 'asc')
                            ->orderBy('historias.updated_at', 'asc')
                            ->get();

        if(empty($derivations) || count($derivations) == 0){
            return response()->json(['msg' => 'no se encontraron filas'], 404);
        }
        return $derivations;
    }

    public function getConsultasInMonitoring()
    {
        $user = \Auth::user();
        $monitor = $user->monitor;
        if(!$monitor){
            return response()->json(['error' => true], 403);
        }

        $derivations = \DB::table('derivations')
                            ->join('historias', 'historias.id','=','derivations.historia_id')
                            ->join('pacientes', 'pacientes.id', '=', 'historias.paciente_id')
                            ->join('consultas', 'consultas.historia_id', '=', 'historias.id')
                            ->join('internos', 'internos.id', '=', 'consultas.interno_id')
                            ->join('users', 'users.id', '=', 'internos.id')
                            ->select('pacientes.id as paciente_id', \DB::raw("CONCAT(nombres,' ',apellidos) as apn"), 'pacientes.dni', 'edad', 'sexo', 'telefono', 'telefono_alternativo', 'derivations.id as derivation_id', 'derivations.created_at', 'derivations.observation', 'derivations.esp_rem_id', 'derivations.historia_id', 'historias.codigo as num_historia', 'historias.condition', 'historias.n_atenciones', 'users.name as interno', 'consultas.id as consulta_id', 'consultas.diagnostico', 'historias.updated_at')
                            ->where('derivations.esp_dest_id', $user->especialidad_id)
                            ->where('derivations.latest', true)
                            ->whereIn('historias.condition', ['monitored', 'fixed'])                            
                            ->whereIn('consultas.condicion',['E', 'R'])
                            ->where('consultas.monitor_id', $monitor->id)
                            //->orderBy('derivations.created_at', 'asc')
                            ->orderBy('historias.updated_at', 'asc')
                            ->get();
        return $derivations;
    }

    public function init_consulta($derivation_id)
    {
        if(!is_numeric($derivation_id)){
            return response()->json(['error' => true], 500);
        }

        $derivation = Derivation::findOrFail($derivation_id);

        if(!empty($derivation->user_id)){
            return response()->json(['error' => true, 'msg' => 'La consulta ya fue seleccionada!'], 500);
        }

        $derivation->user_id = \Auth::user()->id;
        $derivation->accepted_at = now();
        $derivation->save();

        $derivation->historia->condition = 'accepted';
        $derivation->historia->save();

        return response()->json(['success' => true], 200);
    }

    public function return_to_queue($derivation_id)
    {
        if(!is_numeric($derivation_id)){
            return response()->json(['error' => true], 500);
        }

        $derivation = Derivation::findOrFail($derivation_id);

        if($derivation->historia->condition != 'accepted' || $derivation->user_id != \Auth::user()->id){
            return response()->json(['error' => true], 403);
        }

        $derivation->user_id = null;
        $derivation->accepted_at = null;
        $derivation->save();

        $derivation->historia->condition = 'derived';
        $derivation->historia->save();

        return response()->json(['success' => true], 200);
    }
}
