<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserEmisoreRequest;
use App\Http\Requests\UpdateUserEmisoreRequest;
use App\Models\UserEmisore;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class UserEmisoreController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $user_emisores = UserEmisore::select('*')->get();
        if (!$request->has('page')) {
            return Inertia::render('Escalafon/EmisorAsignacion/Listar', compact('user_emisores'));
        }

        $query = UserEmisore::where('nombre', 'like', '%' . $request->filter . '%')
            ->orderBy('id', 'ASC');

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
        return Inertia::render('Escalafon/EmisorAsignacion/NuevoMostrar');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreUserEmisoreRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreUserEmisoreRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\UserEmisore  $userEmisore
     * @return \Illuminate\Http\Response
     */
    public function show(User $user)
    {
        dd($userEmisore);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\UserEmisore  $userEmisore
     * @return \Illuminate\Http\Response
     */
    public function edit(UserEmisore $userEmisore)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateUserEmisoreRequest  $request
     * @param  \App\Models\UserEmisore  $userEmisore
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateUserEmisoreRequest $request, UserEmisore $userEmisore)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\UserEmisore  $userEmisore
     * @return \Illuminate\Http\Response
     */
    public function destroy(UserEmisore $userEmisore)
    {
        //
    }

    public function user_emisores()
    {
        $user_id = auth()->user()->id;
        $user_emisores = UserEmisore::where('user_id', $user_id);
        return response()->json(['status'=>200, 'data'=>$user_emisores]);
    }
}
