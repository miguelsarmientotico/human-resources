<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use App\Models\AccesoGoogle;
use Illuminate\Support\Facades\Auth;
use Exception;

class LoginWithGoogleController extends Controller
{
    public function redirectToGoogle()
    {        
        return Socialite::driver('google')->with(['hd' => 'unsa.edu.pe'])->redirect();
    }

    public function handleGoogleCallback()
    {
        try {             
            // $operador = \DB::table('operadores')
            // ->join('users','users.id','=','operadores.id')
            // ->where('users.email', $user->email)->first();     
    
            
            // if (!$operador) { // si no es personal de grados
            //     \Session::flash('errorLoginMessage', "Lo sentimos, esta aplicación es solo para personal registrado en el Sistema de Admisión");
            //     return redirect()->to('acceso-admin');
            // }
            
            //$finduser = User::where('google_id', $user->id)->first();

            $user = Socialite::driver('google')->user();
            
            $finduser = User::where('google_id', $user->id)->first();

            if($finduser){
                print_r("Entro");
                Auth::login($finduser);
                return redirect()->intended('admin/usuarios'); 
                //return redirect('/home');
            }
            else {      
                print_r($user->email);
                print_r($user->id);
                print_r("aqui de nuevo");
                $updatedUser = User::updateOrCreate(
                    ['email' => $user->email],
                    [
                        'google_id' => $user->id,
					]
                );
                print_r("aqui saliendo");
                Auth::login($updatedUser);
      
                return redirect()->intended('admin/usuarios'); 
            }
      
        } catch (Exception $e) {
            \Log::warning('LoginWithGoogleController@handleGoogleCallback, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
        }
    }   
}