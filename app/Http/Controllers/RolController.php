<?php

namespace App\Http\Controllers;

use App\Http\Requests\RolStoreRequest;
use App\Http\Requests\RolUpdateRequest;
use App\Models\Rol;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if (!$request->has('page')) {
            return Inertia::render('Escalafon/Roles/Listar');
        }

        $query = Rol::where('name', 'ilike', '%' . $request->filter . '%')->orderBy('id','ASC');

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
        $role = new Rol();
        $role->name = "";
        $role->permisos_seleccionados = array();
        $permissions = Permission::all();

        return Inertia::render('Escalafon/Roles/NuevoMostrar', compact('role', 'permissions'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(RolStoreRequest $request)
    {
        try {
            $rol = new Rol();
            $rol->name = $request->name;
            $rol->guard_name = 'sanctum';
            $rol->syncPermissions($request->permisos_seleccionados);
            $rol->save();
            $result = ['successMessage' => 'Rol registrado con éxito'];
        } catch (\Exception $e) {
            $result = ['errorMessage' => 'No se pudo registrar el rol'];
            Log::error('RolController@store, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
        }

        return redirect()->route('escalafon.roles.index')->with($result);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Rol $role)
    {
        $rol_permissions = $role->permissions()->select('id')->get();
        $permisos_seleccionados = array();

        foreach ($rol_permissions as $key => $rol_permission) {
            $permisos_seleccionados[$key] = $rol_permission->id;
        }

        $role->permisos_seleccionados = $permisos_seleccionados;
        $permissions = Permission::all();

        return Inertia::render('Escalafon/Roles/NuevoMostrar', compact('role', 'permissions'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(RolUpdateRequest $request, Rol $role)
    {
        \Log::Info($role);
        try {
            $role->name = $request->name;
            $role->syncPermissions($request->permisos_seleccionados);
            $role->update();
            $result = ['successMessage' => 'Rol actualizado con éxito'];
        } catch (\Exception $e) {
            $result = ['errorMessage' => 'No se pudo actualizar el rol'];
            Log::error('RolController@update, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
        }
        return Inertia::render('Escalafon/Roles/Listar')->with($result);
        //return redirect()->route('admin.roles.index')
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Rol $role)
    {
        try {
            $role->delete();
            $result = ['successMessage' => 'Rol eliminado con éxito'];
        } catch (\Exception $e) {
            $result = ['errorMessage' => 'No se pudo eliminar el rol'];
            Log::error('RolController@destroy, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
        }
        return redirect()->route('escalafon.roles.index')->with($result);
    }

    /**
     * Restore the specified resource from storage.
     *
     * @param  $rol_id
     * @return \Illuminate\Http\Response
     */
    public function restore($rol_id)
    {
        try {
            $role = Rol::withTrashed()->findOrFail($rol_id);
            $role->restore();
            $result = ['successMessage' => 'Rol restaurado con éxito'];
        } catch (\Exception $e) {
            $result = ['errorMessage' => 'No se pudo restaurar el rol'];
            Log::error('RolController@restore, Detalle: "' . $e->getMessage() . '" on file ' . $e->getFile() . ':' . $e->getLine());
        }

        return redirect()->back()->with($result);
    }
}
