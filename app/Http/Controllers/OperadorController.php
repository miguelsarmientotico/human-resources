<?php

namespace App\Http\Controllers;

use App\Http\Requests\OperadorStoreRequest;
use Illuminate\Http\Request;
use App\Models\Inscripcion;
use App\Models\Postulante;
use App\Models\Operador;
use App\Models\DistribucionAtencion;
use App\Models\TipoExtraordinario;
use App\Models\Atencion;
use App\Models\DocuTipo;
use App\Models\Rol;
use App\Models\Exoneracion;
use App\Models\User;
use App\Models\ProcesoFase;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Permission;

class OperadorController extends Controller
{
    public function index(Request $request)
    {
        if (!$request->has('page')) {
            return Inertia::render('Admin/Operadores/Listar');
        }

        //$query = User::where('users.firstname', 'like', '%' . $request->filter . '%');

        //$query = Operador::join('users', 'users.id', '=', 'operadores.id')
        $query = Operador::join('users', 'users.id', '=', 'operadores.id')
            ->select(DB::raw("CONCAT(users.firstname, ' ', users.fathername, ' ', users.mothername) AS name"), 'users.email',  'operadores.*')
            ->where('users.firstname', 'like', '%' . $request->filter . '%')
            ->orderBy('users.id','ASC');

        $sortby = $request->sortby;

        if ($sortby && !empty($sortby)) {
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
        } else {
            $query = $query->withTrashed();
        }


        return $query->paginate($request->size);
    }
    public function show(Operador $operador)
    {
        $operador->load('user');
        $usuario = $operador->user;
        $docu_tipos = DocuTipo::select('id as value', 'desc as text')->get();
        $supervisores = Operador::with('user')
                            ->whereHas('user.roles', function($q){ $q->where('name', 'Supervisor'); })->whereNull('deleted_at')
                            ->get();

        $roles = Rol::select('name as value', 'name as text')->orderBy('name', 'asc')->get();
        $usuario->roles_seleccionados = $usuario->getRoleNames();

        $permissions = Permission::all();
        $all_permissions = $usuario->getAllPermissions();

        $permisos_seleccionados = array();

        foreach ($all_permissions as $key => $permission) {
            $permisos_seleccionados[$key] = $permission->id;
        }

        $usuario->permisos_seleccionados = $permisos_seleccionados;


        return Inertia::render('Admin/Operadores/NuevoMostrar', compact('operador', 'docu_tipos', 'supervisores', 'usuario', 'roles', 'permissions'));
    }

    public function create()
    {
        $operador = new Operador();
        $docu_tipos = DocuTipo::select('id as value', 'desc as text')->get();
        $supervisores = Operador::with('user')->whereHas('user.roles', function($q){ $q->where('name', 'Supervisor'); })->whereNull('deleted_at')->get();

        $roles = Rol::select('name as value', 'name as text')->orderBy('name', 'asc')->get();

        /*$usuario = new User();
        $usuario->firstname = '';
        $usuario->fathername = '';
        $usuario->mothername = '';
        $usuario->email = '';
        $usuario->docu_tipo_id = '';
        $usuario->ndoc = '';
        $usuario->email_verified_at = '';
        $usuario->password = '';
        $usuario->roles_seleccionados = array();*/
        return Inertia::render('Admin/Operadores/NuevoMostrar', compact('operador', 'docu_tipos', 'supervisores', 'roles'));
    }

    public function store(OperadorStoreRequest $request)
    {
        try {
            $user = new User;
            $user->firstname = $request->firstname;
            $user->fathername = $request->fathername;
            $user->mothername = $request->mothername;
            $user->email = $request->email;
            $user->docu_tipo_id = $request->docu_tipo_id;
            $user->ndoc = $request->ndoc;
            $user->email_verified_at = now();
            $user->password = Hash::make('password');
            $user->syncRoles($request->roles_seleccionados);
            $user->save();

            $operador = new Operador;
            $operador->id = $user->id;
            $operador->is_admin = $request->is_admin;
            $operador->supervisor_id = $request->supervisor_id;
            $operador->created_at = now();
            $operador->save();

            $result = ['successMessage' => 'Operador creado con éxito'];
        } catch (\Exception $e) {
            $result = ['errorMessage' => 'No se pudo crear el operador'];
            Log::warning('OperadorController@store, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
        }
        return Inertia::render('Admin/Operadores/Listar')->with($result);
    }

    public function update(Request $request, Operador $operador)
    {
        /*$request->validate([
            'firstname' => 'required',
            'mothername' => 'required',
            'fathername' => 'required',
            'docu_tipo_id' => 'required',
            'ndoc' => 'required|min:8',
            'email' => 'required',
            'is_admin' => 'required|boolean',
            'is_supervisor' => 'required|boolean',
            'supervisor_id' => 'not_in:'.auth()->user()->id.'|required_if:is_supervisor,false|nullable|integer'
        ]);*/

        /*if ($request->is_supervisor == false) {
            $n_supervisados = Operador::where('supervisor_id', $operador->id)->count();
            if ($n_supervisados > 0) {
                $result = ['errorMessage' => 'No se puede cambiar su estado porque varios operadores dependen de el.'];
                return redirect()->route('admin.operadores.index')->with($result);
            }
        }*/

        $operador->is_admin = $request->is_admin;
        $operador->supervisor_id = $request->supervisor_id;

        $user = $operador->user;
        $user->firstname = $request->firstname;
        $user->mothername = $request->mothername;
        $user->fathername = $request->fathername;
        $user->docu_tipo_id = $request->docu_tipo_id;
        $user->ndoc = $request->ndoc;
        $user->email = $request->email;
        $user->syncRoles($request->roles_seleccionados);
        $user->syncPermissions($request->permisos_seleccionados);

        if ($operador->update() && $user->update()) {
            $result = ['successMessage' => 'Actualizado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo actualizar'];
        }
        return Inertia::render('Admin/Operadores/Listar')->with($result);
        //return redirect()->route('admin.operadores.index')->with($result);
    }

    public function destroy(Operador $operador)
    {
        if ($operador->delete()) {
            $result = ['successMessage' => 'Autoridad eliminada con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo eliminar la autoridad'];
        }

        return redirect()->back()->with($result);
    }

    public function restore($operador_id)
    {
        try {
            $operador = Operador::withTrashed()->findOrFail($operador_id);
            $operador->restore();
            $result = ['successMessage' => 'Operador restaurado con éxito'];
        } catch (\Exception $e) {
            $result = ['errorMessage' => 'No se pudo restaurar el operador'];
            \Log::warning('OperadorController@restore, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
        }

        return redirect()->back()->with($result);
    }

    // Retorna todas las inscripciones de un proceso para repartir entre los operadores
    public function repartirValidacionesOperadores()
    {
        $modalidades_activas = \DB::table('proceso_fases as pf')
            ->join('procesos as p', 'p.id', '=', 'pf.proceso_id')
            ->join('fases as f', 'f.id', '=', 'pf.fase_id')
            ->select('pf.id', 'pf.anho', 'pf.proceso_id', 'pf.fase_id', 'p.descripcion as proceso', 'f.descripcion as fase')
            ->where('pf.activo_insc', '=', true)
            ->get();

        $operadores = \DB::table('operadores')->join('users', 'users.id', '=', 'operadores.id')
            ->select('operadores.id', 'users.id as user_id', 'users.firstname', 'users.fathername')
            ->where('is_admin', false)
            ->get();

        return Inertia::render('Admin/Repartir', [
            'modalidades_activas' => $modalidades_activas,
            'operadores' => $operadores
        ]);
    }

    // Retorna atenciones asignadas al operador
    public function getBandejaItems()
    {
        $inscripciones = Inscripcion::all();
        return $inscripciones;
    }



    public function showDescuentos()
    {
        $modalidades_activas = \DB::table('proceso_fases as pf')
            ->join('procesos as p', 'p.id', '=', 'pf.proceso_id')
            ->join('fases as f', 'f.id', '=', 'pf.fase_id')
            ->select('pf.id as value', "pf.nombre as text")
            ->where('pf.activo_busqueda', '=', true)    // procesos activos
            ->orderByDesc('pf.id')
            ->get();

        return Inertia::render('Operador/Operaciones/Descuentos/Busqueda', compact('modalidades_activas'));
    }

    public function getDistribucionAtenciones(Request $request)
    {
        if (!$request->has('page')) {
            return Inertia::render('Operador/Operaciones/Distribucion');
        }

        // ESTA CONSULTA ESTA HECHA EN MYSQL!!
        /* $query = \DB::table('proceso_fases as pf')
            ->join('procesos', 'procesos.id', '=', 'pf.proceso_id')
            ->join('fases', 'fases.id', '=', 'pf.fase_id')
            ->leftJoin('distribucion_atenciones as da', 'da.proceso_fase_id', '=', 'pf.id')
            ->leftJoin('users', 'users.id', '=', 'da.operador_id')
            ->select('pf.id', \DB::raw("CONCAT(procesos.descripcion, ' ', fases.descripcion, ' ', pf.anho) AS proceso"), 'pf.activo_insc', 'pf.activo',  
                \DB::raw("GROUP_CONCAT(DISTINCT users.firstname SEPARATOR ', ') as operadores"), 
                \DB::raw("SUM(da.total) as total_atenciones"), 
                \DB::raw("COUNT(IF(da.atendiendo = true, 1, NULL)) 'atendiendo'"))
            ->groupBy('pf.id', 'procesos.descripcion', 'fases.descripcion', 'pf.anho', 'pf.activo_insc', 'pf.activo'); */

        // ESTA CONSULTA ESTA HECHA EN POSTGRES!!
        $consulta2 = \DB::table('distribucion_atenciones as da')
            ->join('users', 'users.id', '=', 'da.operador_id')
            ->select('operador_id', 'proceso_fase_id', 'users.firstname', \DB::raw('MAX(total) as total'))
            ->groupBy('operador_id', 'proceso_fase_id', 'users.firstname');

        $query = \DB::table('proceso_fases as pf')
            ->join('procesos', 'procesos.id', '=', 'pf.proceso_id')
            ->join('fases', 'fases.id', '=', 'pf.fase_id')
            ->leftJoinSub($consulta2, 'consulta2', function ($join) { $join->on('pf.id', '=', 'consulta2.proceso_fase_id');})
            ->select('pf.id', \DB::raw("CONCAT(procesos.descripcion, ' ', fases.descripcion, ' ', pf.anho) AS proceso"), 'pf.activo_insc', 'pf.activo',  
                \DB::raw("string_agg(DISTINCT consulta2.firstname, ', ') as operadores"), 
                \DB::raw("SUM(consulta2.total) as total_atenciones")
            )
            ->groupBy('pf.id', 'procesos.descripcion', 'fases.descripcion', 'pf.anho', 'pf.activo_insc', 'pf.activo');

        if (!empty($request->filter)) {
            $query = $query->where('procesos.descripcion', 'like', '%' . $request->filter . '%');
        }

        $sortby = $request->sortby;

        if ($sortby && !empty($sortby)) {
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
        }

        return $query->paginate($request->size);
    }

    public function getPersonalAsignado($proceso_fase_id)
    {
        $consulta2 = Atencion::join('inscripciones', 'atenciones.inscripcion_id', '=', 'inscripciones.id')
            ->select('operador_id as op_id', \DB::raw('COUNT(*) as n_pendiente'))
            ->where('atenciones.estado', 1)
            ->where('atenciones.condicion',true)
            ->where('inscripciones.proceso_fase_id', $proceso_fase_id)
            ->groupBy('operador_id');

        $personal_asignado = User::role('Operador')->without('roles', 'permissions')
        ->join('operadores', 'users.id', '=', 'operadores.id')
        ->select('operadores.id as operador_id', \DB::raw("CONCAT(users.firstname, ' ', users.fathername, ' ', users.mothername) AS name"), /*'supervisor_id',*/ \DB::raw('MAX(total) as total'), \DB::raw('bool_or(CASE WHEN tipo_extraordinario_id is not null THEN atendiendo ELSE false END) as atendiendo_modalidad'), \DB::raw('bool_or(CASE WHEN tipo_extraordinario_id is null THEN atendiendo ELSE false END) as atendiendo_proceso'), \DB::raw('MAX(last_assigned_at) as last_assigned_at'), \DB::raw("string_agg(tipo_extraordinario_id, '-') as modalidades"), 'consulta2.*')
        ->leftJoin('distribucion_atenciones', function ($join) use($proceso_fase_id){
            $join->on('users.id', '=', 'distribucion_atenciones.operador_id')
                ->where('distribucion_atenciones.proceso_fase_id', $proceso_fase_id)
                ->where('distribucion_atenciones.atendiendo', true);
        })
        ->leftJoinSub($consulta2, 'consulta2', function ($join) { $join->on('users.id', '=', 'consulta2.op_id');})
        ->groupBy('users.id','operadores.id', 'name', 'consulta2.op_id', 'n_pendiente')
        ->orderBy('users.id')
        ->get();

        $proceso = ProcesoFase::where('id',$proceso_fase_id)->first();

        $operadores = \DB::table('distribucion_atenciones as d')
            ->join('users', 'users.id', '=', 'd.operador_id')
            ->select(\DB::raw("CONCAT(users.firstname, ' ', users.fathername, ' ', users.mothername) AS text"), 'd.operador_id as value', \DB::raw("false as disabled"))
            ->where('d.proceso_fase_id', $proceso_fase_id)
            ->where('d.atendiendo', true)
            ->groupBy('operador_id', 'text')
            ->get();
        
        $operadores->prepend(['value' => null, 'text' => "Selecciona uno"]);

        // Si es un proceso extraordinario
        if($proceso->proceso->id == 3){
            $tipo_extraordinarios = TipoExtraordinario::select('id as value', 'descripcion as text')->where('estado', true)->get();
        } else {
            $tipo_extraordinarios = Collect([]);
        }

        $tipo_extraordinarios->prepend(['value' => null, 'text' => "Cualquier modalidad del proceso"]);

        return Inertia::render('Operador/Operaciones/PersonalAsignado', compact('personal_asignado', 'proceso', 'operadores', 'tipo_extraordinarios'));
    }

    public function asignarPersonalAtencion(Request $request)
    {
        $validated = $request->validate([
            'proceso_fase_id' => 'required|integer',
            'operador_id' => 'required|integer',
            'modalidades' => 'present|array|min:0',
            'modalidades.*' => 'nullable|string|distinct|size:1',
        ]);

        $contains_null = in_array(null, $request->modalidades);
        $modalidades = array_diff($request->modalidades, [null]);

        try {
            \DB::beginTransaction();
            foreach($request->modalidades as $m){
                \DB::table('distribucion_atenciones')
                    ->updateOrInsert(
                        [
                            'operador_id' => $request->operador_id,
                            'proceso_fase_id' => $request->proceso_fase_id,
                            'tipo_extraordinario_id' => $m
                        ],
                        ['atendiendo' => true]
                    );
            }

            \DB::table('distribucion_atenciones')
                ->where('operador_id', $request->operador_id)
                ->where('proceso_fase_id', $request->proceso_fase_id)
                ->where(function ($query) use ($modalidades, $contains_null) {
                    $query->whereNotIn('tipo_extraordinario_id', $modalidades)
                        ->when($contains_null, function ($query) {
                            return $query->whereNotNull('tipo_extraordinario_id');
                        }, function ($query) {
                            return $query->orWhereNull('tipo_extraordinario_id');
                        });
                })
                ->update(
                    [
                        'atendiendo' => false
                    ],
                );
            
            \DB::commit();
            $result = ['successMessage' => 'Asignacion de personal a proceso actualizado con exito.'];
        } catch (\Exception $e) {
            \DB::rollBack();
            $result = ['errorMessage' => 'No se pudo realizar la operacion'];
            \Log::warning('OperadorController@asignarPersonalAtencion, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
        }

        return redirect()->back()->with($result);
    }

    public function reasignarAtenciones(Request $request)
    {
        try {
            $validated = $request->validate([
                'cantidad' => 'required|integer',
                'operador_ant' => 'required|integer',
                'operador_new' => 'required|integer',
                'proceso_fase_id' => 'required|integer'
            ]);
    
            $por_atender = Atencion::join('inscripciones as i', 'i.id', '=', 'atenciones.inscripcion_id')
                            ->where('i.proceso_fase_id', $request->proceso_fase_id)
                            ->where('operador_id', $request->operador_ant)
                            ->where('atenciones.estado', 1)->where('condicion',true)->count();

            if ($por_atender < $request->cantidad) {
                $result = ['errorMessage' => 'No se pudo realizar la operacion, no tiene suficientes atenciones disponibles'];
            } else {
                $atenciones_ids = \DB::table('atenciones')
                    ->join('inscripciones', 'inscripciones.id', '=', 'atenciones.inscripcion_id')
                    ->select('atenciones.id')
                    ->where('atenciones.operador_id', $request->operador_ant)
                    ->where('inscripciones.proceso_fase_id', $request->proceso_fase_id)
                    ->where('atenciones.estado', 1) // solo las que esten en estado 1
                    ->where('condicion',true)   // solo los que aun no han sido atendidos
                    ->limit($request->cantidad)->get()
                    ->pluck('id')->all();
                
                $n_por_reasignar = count($atenciones_ids);
                if ($n_por_reasignar > 0) {
                    $affected = \DB::table('atenciones')->whereIn('id', $atenciones_ids)->update([
                        'operador_id' => $request->operador_new,
                        'fecha_asignado' => now()
                    ]);

                    $affected = \DB::table('distribucion_atenciones')
                        ->where('operador_id', $request->operador_ant)
                        ->where('proceso_fase_id', $request->proceso_fase_id)
                        ->update([
                            'total' => \DB::raw('total-' . $n_por_reasignar),
                        ]);

                    $operador_nuevo = \DB::table('distribucion_atenciones')
                        ->where('operador_id', $request->operador_new)
                        ->where('proceso_fase_id', $request->proceso_fase_id)
                        ->first();
                    
                    $affected = \DB::table('distribucion_atenciones')
                        ->where('operador_id', $request->operador_new)
                        ->where('proceso_fase_id', $request->proceso_fase_id)
                        ->update([
                            'total' => \DB::raw('total+' . $n_por_reasignar),
                        ]);
    
                    $result = ['successMessage' => 'Reasignacion Exitosa'];
                } else {
                    $result = ['errorMessage' => 'No se pudo reasignar la cantidad indicada.'];
                }
            }
        } catch (Exception $e) {
            $result = ['errorMessage' => 'No se pudo reasignar la cantidad indicada.' . $e];
            Log::error('OperadorController@reasignarAtenciones, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
        }   

        return redirect()->back()->with($result);
    }

    public function search(Request $request)
    {
        if (empty($request->field)) {
            return [];
        }

        //\Log::info($request);

        switch ($request->field) {
            case 'ndoc':
                $searchField = 'users.ndoc';
                /*$exoneracion = Exoneracion::select('ed_ndoc', 'ed_monto')
                    ->whereIn('ed_tipo', ['I', 'T'])
                    ->where('ed_ndoc', $request->keywords)
                    ->first();*/
                break;
            case 'nombre_completo':
                    $searchField = User::raw("UPPER(CONCAT(firstname, ' ',fathername, ' ', mothername))");
                    $user = User::where(\DB::raw("UPPER(CONCAT(firstname, ' ',fathername, ' ', mothername))"), 'like', '%' . strtoupper($request->keywords) . '%')->first();
                    //\Log::info($user);
                    /*$exoneracion = Exoneracion::select('ed_ndoc', 'ed_monto')
                        ->whereIn('ed_tipo', ['I', 'T'])
                        ->where('ed_ndoc', $user->ndoc)
                        ->first();*/
                break;                
            /*case 'fathername':
                $searchField = 'users.fathername';
                $user = User::where('fathername',$request->keywords)->first();
                $exoneracion = Exoneracion::select('ed_ndoc', 'ed_monto')
                    ->whereIn('ed_tipo', ['I', 'T'])
                    ->where('ed_ndoc', $user->ndoc)
                    ->first();
                break;
            case 'mothername':
                $searchField = 'users.mothername';
                $user = User::where('mothername',$request->keywords)->first();
                $exoneracion = Exoneracion::select('ed_ndoc', 'ed_monto')
                    ->whereIn('ed_tipo', ['I', 'T'])
                    ->where('ed_ndoc', $user->ndoc)
                    ->first();
                break;
            case 'firstname':
                $searchField = 'users.firstname';
                $user = User::where('firstname',$request->keywords)->first();
                $exoneracion = Exoneracion::select('ed_ndoc', 'ed_monto')
                    ->whereIn('ed_tipo', ['I', 'T'])
                    ->where('ed_ndoc', $user->ndoc)
                    ->first();
                break;*/
            case 'email':
                $searchField = 'users.email';
                $user = User::where('email',$request->keywords)->first();
                /*$exoneracion = Exoneracion::select('ed_ndoc', 'ed_monto')
                    ->whereIn('ed_tipo', ['I', 'T'])
                    ->where('ed_ndoc', $user->ndoc)
                    ->first();*/
                break;
            case 'codigo_web':
                $searchField = 'inscripciones.codigo_web';
                $inscripcion = Inscripcion::where('codigo_web',$request->keywords)->first();
                $postulante = Postulante::where('id',$inscripcion->postulante_id)->first();
                $user = User::where('id',$postulante->user_id)->first();
                /*$exoneracion = Exoneracion::select('ed_ndoc', 'ed_monto')
                    ->whereIn('ed_tipo', ['I', 'T'])
                    ->where('ed_ndoc', $user->ndoc)
                    ->first();*/
                break;
            default:
                $searchField = 'users.ndoc';
                break;
        }        

        //if(!$exoneracion){
                $postulantes = \DB::table('users')
                ->leftJoin('postulantes', 'users.id', '=', 'postulantes.user_id')
                ->leftJoin('inscripciones', 'postulantes.id', '=', 'inscripciones.postulante_id')
                ->leftJoin('proceso_fases', 'proceso_fases.id', '=', 'inscripciones.proceso_fase_id')
                ->select(
                    'users.id',
                    \DB::raw("CONCAT(users.fathername, '/', users.mothername, ', ' , users.firstname) as nombre"),
                    'users.email',
                    'users.docu_tipo_id',
                    'users.ndoc',
                    'users.created_at',
                    'postulantes.id as postulante_id',
                    'inscripciones.id as inscripcion_id',
                    'proceso_fases.nombre as modalidad'
                    //'postulantes.colegio_id as colegio',
                )
                ->where('inscripciones.estado','!=',3)
                ->where($searchField, 'LIKE', '%' . $request->keywords . '%')
                ->orderBy('nombre')
                //->groupBy('users.id', 'users.fathername', 'users.mothername', 'users.firstname', 'users.email', 'users.docu_tipo_id', 'users.ndoc', 'users.created_at', 'inscripciones.id', 'postulantes.id', 'proceso_fases.nombre')
                ->get();
                //\Log::info($postulantes);
        //}        

        return $postulantes;
    }

    public function countAtencionesOperador(Request $request)
    {
        $operador_id = $request->operador_id;
        $proceso_fase_id = $request->proceso_fase_id;
        
        try {
            $data = Atencion::join('inscripciones as i', 'i.id', '=', 'atenciones.inscripcion_id')
                        ->leftJoin('tipo_extraordinarios as t', 't.id', '=', 'i.tipo_extraordinario_id')
                        ->select('operador_id', 't.descripcion as modalidad', 'atenciones.estado', \DB::raw("COUNT(*)"))
                        ->where('i.proceso_fase_id', $proceso_fase_id)
                        ->where('condicion', true )
                        ->where('operador_id', $operador_id)
                        ->groupBy('operador_id', 'modalidad', 'atenciones.estado')
                        ->orderBy('modalidad', 'asc')
                        ->get();

            $keyed = $data->groupBy('modalidad');
            $keyed->all();

            //$data->total_atenciones = Atencion::where('condicion',true )->where('operador_id',$operador_id)->get()->count();
               
            $result = ['successMessage' => 'Se obtubo datos del operador con exito.', 'error' => false, 'data' => $keyed];
        } catch (Exception $e) {
            $result = ['errorMessage' => 'No se pudo obtener datos del operador.' . $e];
            Log::error('OperadorController@countAtencionesOperador, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
        }

        return $result;
    }
}
