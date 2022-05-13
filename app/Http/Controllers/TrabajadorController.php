<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use App\Models\InfoNumeros;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TrabajadorController extends Controller
{
    //
    public function index(Request $request)
    {
        // if(!$request->has('page')){
        //     return Inertia::render('Trabajador/ListarTrabajador');
        // }
        return Inertia::render('Trabajador/ListarTrabajador');
    }
    public function show(){

        $correo_personal = auth()->user()->email;
        // \Log::info(auth()->user()->email);

        $personal = Persona::select('id','nombres','apellido_paterno','apellido_materno','nacionalidad','sexo','correo_institucional','correo_principal','estado_civil','grupo_sanguineo','fecha_nacimiento')
            ->where('personas.correo_institucional', $correo_personal)
            ->first();

        $info_numeros = InfoNumeros::select('info_numeros.*')
            ->where('info_numeros.persona_id', $personal->id)
            ->orderBy('info_numeros.id', 'ASC')
            ->get();
            
        // \Log::info($personal);

        return Inertia::render('Trabajador/ListarTrabajador', compact('personal','info_numeros'));
    }
}
