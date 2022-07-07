<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use App\Http\Requests\StoreHistorialUsuarioRequest;
use App\Http\Requests\UpdateHistorialUsuarioRequest;
use App\Models\HistorialUsuario;

class HistorialUsuarioController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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
    public function store(Request $request)
    {
      $input = $request->validate([
        'nombre_tabla' => 'required',
        'statement' => 'required',
        'tabla_id' => 'required',
        'descripcion' => 'required',
      ]);

      $google_user = Socialite::driver('google')->stateless()->user();
      $finduser = User::where('email', $google_user->email)->first();
      dd($finduser);

      $historial_usuario = new HistorialUsuario;
      $historial_usuario->nombre_tabla = $request->nombre_tabla;
      $historial_usuario->statement = $request->statement;
      $historial_usuario->tabla_id = $request->tabla_id;
      $historial_usuario->descripcion = $request->descripcion;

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
