<?php

namespace App\Http\Controllers;

use App\Jobs\SendEmailJob;
use Illuminate\Http\Request;

class EmailController extends Controller
{
    public function SendTestEmail()
    {
        try {        
            $data = [
                'email' => 'edson.lipa@gmail.com',
                'subjet' => 'correo enviado '
            ];
            
            SendEmailJob::dispatch($data);

            // $mail=new DerivarMailable($graduando);
            // Mail::to('elipau@unsa.edu.pe')->send($mail);
                
            $result = ['successMessage' => 'correo enviado con éxito'];            
        } catch (\Exception $e) {
            $result = ['errorMessage' => 'No se pudo enviar correo'];
            \Log::error('EmailController@SendTestEmail, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
        } 
    }
}
