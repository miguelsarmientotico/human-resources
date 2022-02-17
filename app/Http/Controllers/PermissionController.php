<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Permission;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class PermissionController extends Controller
{
    public function index(Request $request)
    {
        if(!$request->has('page')){
            return Inertia::render('Escalafon/Permissions/Listar');
        }

        $query = Permission::where('name', 'ilike', '%' . $request->filter . '%')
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

    public function show(Permission $permission){
        return Inertia::render('Escalafon/Permissions/NuevoMostrar', compact('permission'));
    }
    
    public function create()
    {
        $permission = null;
        return Inertia::render('Escalafon/Permissions/NuevoMostrar', compact('permission'));
    }

    public function store(Request $request)
    {
        $input = $request->validate([
            'name' => 'required',
        ]);

        $permission = new Permission;
        $permission->name = $request->name;
        $permission->guard_name = 'sanctum';

        if ($permission->save()) {
            $result = ['successMessage' => 'Permiso creado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo crear el Permiso'];
        }

        return redirect()->route('escalafon.permissions.index')->with($result);
    }

    public function update(Request $request, Permission $permission)
    {
        $input = $request->validate([
            'name' => 'required',
        ]);

        $permission->name = $request->name;
        $permission->guard_name = 'sanctum';

        if ($permission->update()) {
            $result = ['successMessage' => 'Actualizado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo actualizar'];
        }

        return redirect()->route('escalafon.permissions.index')->with($result);
    }

    public function destroy(Permission $permission){
        if ($permission->delete()) {
            $result = ['successMessage' => 'Permiso eliminado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo eliminar el Permiso'];
        }

        return redirect()->back()->with($result);
    }

    public function restore($id) 
    {                   
        try {
            $permission = Permission::withTrashed()->findOrFail($id);
            $permission->restore();
            $result = ['successMessage' => 'Permiso restaurado con éxito'];
        }
        catch(\Exception $e) {
            $result = ['errorMessage' => 'No se pudo restaurar el Permiso'];
            \Log::warning('PermissionController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
        }        

        return redirect()->back()->with($result);
    }
}
