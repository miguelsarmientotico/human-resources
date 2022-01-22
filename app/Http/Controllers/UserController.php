<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\PostulanteAntiguo;
use App\Models\Postulante;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function consultaSisacad($dni)
    {
        $alumno = Alumno::where('dic', "D".$dni)->orWhere('dic', 'E' . $dni)->first();
        // $alumno = \DB::table('acdiden as a')
        //     ->select('a.apn')
        //     ->where('a.dic', "D".$dni)
        //     ->first();
        
            
        if($alumno == null){
            return null;
        }
        return $alumno->apn;
    }

    public function consultaPostAntiguo($dni)
    {
        //$alumno = Alumno::where('dic', "D".$dni)->first();
        $post_antiguo = PostulanteAntiguo::where('post_ndoc', $dni)->first();

        
            
        if($post_antiguo == null){
            return null;
        }
        return $post_antiguo;
    }

    public function consultaPostulante($user_id)
    {
        $postulante = Postulante::where('user_id', $user_id)->first();
        // \Log::info($postulante);
        // \Log::info("Consultando");
        if ($postulante == null/*||!$postulante->insc*/) {
            return "Not found";
        } else{
            return $postulante;

        }
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required',
            'tipo_id' => 'required',
            'email' => 'required',
        ]);

        $user->name = $request->name;
        $user->tipo_id = $request->tipo_id;
        $user->email = $request->email;

        if ($user->update()) {
            $result = ['successMessage' => 'Actualizado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo actualizar'];
        }

        return redirect()->route('gestion.users.index')->with($result);
    }
}
