<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Http\Requests\StoreEmisorUserRequest;
use App\Http\Requests\UpdateEmisorUserRequest;
use App\Models\EmisorUser;
use App\Models\EmisorTipo;
use App\Models\User;

class EmisorUserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if (!$request->has('page')) {
            return Inertia::render('EmisionDocumentos/Configuraciones/EmisorUsuarios/Listar');
        }

        $query = EmisorUser::where('nombre', 'like', '%' . $request->filter . '%')
            ->orderBy('id', 'ASC');

        $sortby = $request->sortby;

        if ($sortby && !empty($sortby)) {
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
        } else {
            //$query = $query->withTrashed();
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
     * @param  \App\Http\Requests\StoreEmisorUserRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreEmisorUserRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\EmisorUser  $emisorUser
     * @return \Illuminate\Http\Response
     */
    public function show(User $emisor_user)
    {
        //dd($emisor_user);
        $user = $emisor_user;
        $emisor_users = EmisorUser::where('user_id', $user->id)->get();
        $emisor_tipos = EmisorTipo::select('*')->get();
        return Inertia::render('EmisionDocumentos/Configuraciones/EmisorUsuarios/NuevoMostrar', compact('user', 'emisor_users', 'emisor_tipos'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\EmisorUser  $emisorUser
     * @return \Illuminate\Http\Response
     */
    public function edit(EmisorUser $emisorUser)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateEmisorUserRequest  $request
     * @param  \App\Models\EmisorUser  $emisorUser
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateEmisorUserRequest $request, EmisorUser $emisorUser)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\EmisorUser  $emisorUser
     * @return \Illuminate\Http\Response
     */
    public function destroy(EmisorUser $emisorUser)
    {
        //
    }
}
