<?php

namespace App\Http\Controllers;

use App\Models\Operador;
use App\Models\Rol;
use App\Models\User;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Spatie\Permission\Models\Permission;

class UsuarioController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if (!$request->has('page')) {
            return Inertia::render('Admin/Usuarios/Listar');
        }

        //$query = User::where('users.firstname', 'like', '%' . $request->filter . '%');

        //$query = Operador::join('users', 'users.id', '=', 'operadores.id')
        $query = Operador::join('users', 'users.id', '=', 'operadores.id')
            ->select(DB::raw("CONCAT(users.firstname, ' ', users.fathername, ' ', users.mothername) AS name"), 'users.email',  'operadores.*')
            ->where('users.firstname', 'like', '%' . $request->filter . '%');

        $sortby = $request->sortby;

        if ($sortby && !empty($sortby)) {
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
        } else {
            $query = $query->withTrashed();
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
        $usuario = new User();
        $usuario->name = "";
        $usuario->email = "";
        $usuario->password = "12345678";
        $usuario->roles_seleccionados = array();
        $roles = Rol::select('name as value', 'name as text')->orderBy('name', 'asc')->get();
        return Inertia::render('Admin/Usuarios/NuevoMostrar', compact('usuario', 'roles'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try {
            $usuario = new User();
            $usuario->firstname = $request->name;
            $usuario->fathername = $request->name;
            $usuario->mothername = $request->name;
            $usuario->docu_tipo_id = 1;
            $usuario->ndoc = '12345678';
            $usuario->password = "12345678";
            $usuario->email = $request->email;
            //$usuario->password = bcrypt($request->password);
            $usuario->syncRoles($request->roles_seleccionados);
            $usuario->save();
            /*Persona::create([
                'codigo' => 'cajero' . $usuario->id,
                'nombre' => 'CAJERO ' . $usuario->name,
                'user_id' => $usuario->id,
            ]);*/
            $result = ['successMessage' => 'Usuario registrado con éxito'];
        } catch (\Exception $e) {
            $result = ['errorMessage' => 'No se pudo registrar el usuario'];
            Log::error('UsuarioController@store, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
        }

        return redirect()->route('admin.usuarios.index')->with($result);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Usuario  $usuario
     * @return \Illuminate\Http\Response
     */
    public function show(Usuario $usuario)
    {
        $roles = Rol::select('name as value', 'name as text')->orderBy('name', 'asc')->get();
        $usuario->roles_seleccionados = $usuario->getRoleNames();

        $permissions = Permission::all();
        $all_permissions = $usuario->getAllPermissions();

        $permisos_seleccionados = array();

        foreach ($all_permissions as $key => $permission) {
            $permisos_seleccionados[$key] = $permission->id;
        }

        $usuario->permisos_seleccionados = $permisos_seleccionados;

        return Inertia::render('Admin/Usuarios/NuevoMostrar', compact('usuario', 'roles', 'permissions'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Usuario  $usuario
     * @return \Illuminate\Http\Response
     */
    public function edit(Usuario $usuario)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Usuario  $usuario
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Usuario $usuario)
    {
        try {
            $usuario->name = $request->name;
            $usuario->email = $request->email;
            $usuario->syncRoles($request->roles_seleccionados);
            $usuario->syncPermissions($request->permisos_seleccionados);
            if ($request->password != "") {
                $usuario->password = bcrypt($request->password);
            }
            $usuario->update();
            $result = ['successMessage' => 'Usuario actualizado con éxito'];
        } catch (\Exception $e) {
            $result = ['errorMessage' => 'No se pudo actualizar el usuario'];
            Log::error('UsuarioController@update, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
        }

        return redirect()->route('admin.usuarios.index')->with($result);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Usuario  $usuario
     * @return \Illuminate\Http\Response
     */
    public function destroy(Usuario $usuario)
    {
        //
    }

    public function get_user_email()
    {
        $user_email=\Auth::user()->email;
        return $user_email;
    }

    public function refreshCsrfToken(){
        return ['csrfToken' => csrf_token()];
    }
}
