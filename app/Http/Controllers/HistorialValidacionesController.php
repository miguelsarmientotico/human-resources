<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Laravel\Socialite\Facades\Socialite;
use App\Models\Persona;
use App\Models\User;
use App\Models\ModelRoles;
use App\Models\AccesoGoogle;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ValidacioneController;
use Exception;
use App\Http\Requests\StoreHistorialUsuarioRequest;
use App\Http\Requests\UpdateHistorialUsuarioRequest;
use App\Models\HistorialUsuario;

class HistorialValidacionesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
      if(!$request->has('page')){
        return Inertia::render('Escalafon/HistorialValidaciones/Listar');
      }

      $query = HistorialUsuario::where('statement', 'like', '%update validacion%')
        ->with("user", "validacion.persona")
        ->orderBy('id', 'ASC');
      //dd($query->first());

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

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreHistorialUsuarioRequest  $request
     * @return \Illuminate\Http\Response
     */
    //public function store(StoreHistorialUsuarioRequest $request)
    public function store($request)
    {

      //$google_user = Socialite::driver('google')->stateless()->user();
      //$finduser = User::where('email', $google_user->email)->first();

      $user_id = auth()->user()->id;
      $historial_usuario = new HistorialUsuario;
      $historial_usuario->user_id = $user_id;
      $historial_usuario->nombre_tabla = $request->nombre_tabla;
      $historial_usuario->statement = $request->statement;
      $historial_usuario->tabla_id = $request->element->id;
      $descripcion = "user_id=".$historial_usuario->user_id." ".$historial_usuario->statement." -> id=".$historial_usuario->tabla_id." ".$historial_usuario->nombre_tabla." => ".json_encode($request->element);
      //$descripcion = "";
      $historial_usuario->descripcion = $descripcion;
//user_id=63 insert -> id=5251 rol_informacion_documento_legajos

      if ($historial_usuario->save()) {
        $result = ['successMessage' => 'Usuario creada con éxito'];
      } else {
        $result = ['errorMessage' => 'No se pudo crear el usuario'];
      }

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\HistorialUsuario  $historialUsuario
     * @return \Illuminate\Http\Response
     */
    public function show(HistorialUsuario $historialUsuario)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\HistorialUsuario  $historialUsuario
     * @return \Illuminate\Http\Response
     */
    public function edit(HistorialUsuario $historialUsuario)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateHistorialUsuarioRequest  $request
     * @param  \App\Models\HistorialUsuario  $historialUsuario
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateHistorialUsuarioRequest $request, HistorialUsuario $historialUsuario)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\HistorialUsuario  $historialUsuario
     * @return \Illuminate\Http\Response
     */
    public function destroy(HistorialUsuario $historialUsuario)
    {
        //
    }
}
