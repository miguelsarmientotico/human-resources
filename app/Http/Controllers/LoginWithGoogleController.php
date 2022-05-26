<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\Persona;
use App\Models\User;
use App\Models\ModelRoles;
use App\Models\AccesoGoogle;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ValidacioneController;
use Exception;

class LoginWithGoogleController extends Controller
{
    public static $roles;
    public function redirectToGoogle()
    {        
        return Socialite::driver('google')->with(['hd' => 'unsa.edu.pe'])->redirect();
    }

    public function handleGoogleCallback()
    {
        try {

            // stateless() es importante porque sino hay problemas con el state de socialite
            // $user = Socialite::driver('google')->user(); 
            $google_user = Socialite::driver('google')->stateless()->user();
            $finduser = User::where('email', $google_user->email)->first();
            //dd($finduser);
            // \Log::info($finduser);
            // Si existe en la tabla de usuarios, con el correo que se authentico en google
            if ($finduser) {

                
                if(!$finduser->google_id){
                    $finduser->google_id = $google_user->id;
                    $finduser->save();
                }
                // auth()->user()->info_validaciones = 12;
                
                Auth::login($finduser);
                // \Log::info(auth()->user()->id);
                return redirect()->intended('admin/dashboard');
            }else{
               
                try {
                    $finduser = Persona::where('correo_institucional', $google_user->email)->first();
                    if($finduser){
                        $list_roles=collect([]);
                        $list_roles->push(5);
                        $usuario = new User();
                        $usuario->name = $google_user->name;
                        $usuario->password = "12345678";
                        $usuario->email =$google_user->email;
                       
                        //$usuario->password = bcrypt($request->password);
                        $usuario->syncRoles($list_roles);
                        
                        if($usuario->save()){
                            $finduser = User::where('email', $google_user->email)->first();

                            $automatizacion = new AutomatizacionController;
                            $info_validaciones = $automatizacion->AutomaticAditionValidation($finduser);

                            $temporalController = new TemporalesController;
                            $info_validaciones2 = $temporalController->TemporalPersona($google_user->email);
                            $query2 =collect();
                            \Log::info($info_validaciones);
                            Auth::login($finduser);
                            // auth()->user()->info_validaciones = $info_validaciones;
                            // \Log::info(auth()->user()->info_validaciones);
                            return redirect()->intended('admin/dashboard');
                        }
                    }else{
                        \Session::flash('errorLoginMessage', "Lo sentimos, esta aplicación es solo para personal registrado en el Sistema de Recursos Humanos");
                        return redirect()->to('acceso-admin');
                    }
                  
               
                    
                } catch (\Exception $e) {
             
                }
               
                // $list_roles=collect([]);
                // $list_roles->push(5);
                // $usuario = new User;
                // $usuario ->email =$google_user->email;
                // $usuario ->name =$google_user->name;
                // $usuario ->password ='123';
                // $usuario ->google_id =$google_user->id;
                // $usuario-> syncRoles($list_roles);
                // Auth::login($usuario);
                //return redirect()->intended('admin/dashboard');  
                // if($usuario->save()){
                  
                //     return redirect()->intended('admin/dashboard');  
                // }
                
            }
      
        } catch (Exception $e) {
            \Log::warning('LoginWithGoogleController@handleGoogleCallback, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
        }
    }   

}
