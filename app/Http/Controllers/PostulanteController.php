<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\CreatePostulanteRequest;
use App\Http\Requests\UpdatePostulanteRequest;
use App\Http\Requests\ConfirmPostulanteRequest;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\User;
use App\Models\Postulante;
use App\Models\Inscripcion;
use App\Models\PostulanteAntiguo;
use Inertia\Inertia;

class PostulanteController extends Controller
{
    public function dirigir() {
        $user = \Auth::user();

        /*if($this->userNotAllowed($user)){
            return redirect('/');
        }*/

        if($user->is_postulante){
            return redirect('modalidades');
        } else {
            return redirect('/preinscripciones/completar_datos');
        }
    }

    protected function userNotAllowed(User $user){
        $postulante = $user->postulante;
        if(!$postulante){
            return false;
        }

        // Verificar que no este en la lista negra
        // Verificar que no ha ingresado este anio
        // Verificar que no tenga dos carreras
    }

    public function store(CreatePostulanteRequest $request)
    {
        $validated = $request->validated();

        $postulante = Postulante::create($validated);
        if (!$postulante->postulante_nuevo){
            $user = User::find($postulante->user_id);
            $post_antiguo = PostulanteAntiguo::where('post_ndoc', $user->ndoc)->first();
            $post_antiguo->migrado = '1';
            $post_antiguo->save();
        }
        return redirect('modalidades');
    }

    public function update(UpdatePostulanteRequest $request, Postulante $postulante)
    {
        $validated = $request->validated();
        $user = \Auth::user();

        $aditional = "";
        $input = collect($validated)->except(['email', 'proceso_fase_id', 'tipo_extraordinario_id'])->toArray();
        $postulante->update($input);

        if(array_key_exists('email', $validated) && $user->email != $validated['email']){
            $user->email = $validated['email'];
            $user->email_verified_at = null;
            $user->save();

            if ($user instanceof MustVerifyEmail) {
                $user->sendEmailVerificationNotification();
                $aditional = "Debe verificar su direccion de correo.";
            }
        }

        return redirect('preinscripciones/formulario/'.$validated['proceso_fase_id'].'/'.$validated['tipo_extraordinario_id']);
    }

    public function editarDatos(Request $request)
    {
        $user = User::find($request->user);
        $postulante = Postulante::find($request->postulante);
        $inscripcion = Inscripcion::find($request->inscripcion);
        
        return Inertia::render('Operador/Modificar/index', [
            'user' => $user,
            'postulante' => $postulante,
            'inscripcion' => $inscripcion,
        ]);
    }
    public function confirmar(ConfirmPostulanteRequest $request,Postulante $postulante)
    {
        try {
            $validated = $request->validated();
            $input = collect($validated)->except(['id', 'user_id'])->toArray();
            
            $postulante->update($input);
            $result = ['successMessage' => 'Se ha confirmado el postulante con éxito','error'=>false];
            //throw $th;
            return redirect('modalidades')->with($result);

        } catch (\Throwable $e) {
            $result = ['errorMessage' => 'No se pudo realizar la confirmacion del postulante','error'=>true];
            \Log::warning('confirmar@SupervisionController, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
            return redirect()->back()->with($result);
        }
        
    }
}