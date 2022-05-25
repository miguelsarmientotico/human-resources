<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LogoutResponse as LogoutResponseContract;
use Illuminate\Support\Str;

class LogoutResponse implements LogoutResponseContract
{
    /**
     * Create an HTTP response that represents the object.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function toResponse($request)
    {
        $http_referer = request()->headers->get('referer');
        $contains = Str::contains($http_referer, '/admin') || Str::contains($http_referer, '/operador');

        if ($request->wantsJson()) {
            return response()->json(['two_factor' => false]);
        }

        if($contains){
            return redirect()->route('login');
            // return redirect('/Auth/LoginAdmin');
        } else {
            return redirect('/');
        }
    }
}