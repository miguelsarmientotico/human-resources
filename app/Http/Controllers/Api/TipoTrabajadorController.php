<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TipoTrabajador;

class TipoTrabajadorController extends Controller
{

    public function index()
    {
        return TipoTrabajador::all();
    }

    public function store(Request $request)
    {
    }

    public function show($id){
    }

    public function update(Request $request, $id)
    {
    }

    public function destroy($id){
    }

}
