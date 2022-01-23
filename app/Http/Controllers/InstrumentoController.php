<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Instrumento;
use Inertia\Inertia;

class InstrumentoController extends Controller
{
    public function instrumentos()
    {
        $instrumentos = Instrumento::all();
        return $instrumentos;
    }

    public function index(Request $request)
    {
        if(!$request->has('page')){
            return Inertia::render('Admin/Instrumentos/Listar');
        }

        $query = \DB::table('instrumentos')
            ->select('id','siglas','nombre')
            ->where('nombre', 'like', '%' . $request->filter . '%'); 
        
        $sortby = $request->sortby;

        if ($sortby && !empty($sortby)) {                        
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
        }
        /*else {
            $query = $query->withTrashed();
        }  */      

        return $query->paginate($request->size);
    } 
}
