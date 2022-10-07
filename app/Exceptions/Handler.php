<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Database\QueryException;
use Illuminate\Http\Response;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array
     */
    protected $dontFlash = [
        'password',
        'password_confirmation',
    ];

    public function report(Throwable $exception)
    {
        if (app()->bound('sentry') && $this->shouldReport($exception)) {
            app('sentry')->captureException($exception);
        }

        parent::report($exception);
    }

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        /*$this->reportable(function (QueryException $e) {
            
        });*/

        $this->renderable(function (QueryException $e, $request) {
            $errorCode = $e->errorInfo[1];          
            switch ($errorCode) {
                case 1062://code dublicate entry 
                    return response([
                        'status' => false,
                        'errors'=>'Duplicate Entry'
                    ],Response::HTTP_NOT_FOUND);    
                    break;
                case 1364:// you can handel any auther error
                    return response([
                        'status' => false,
                        'errors'=>$e->getMessage()
                    ],Response::HTTP_NOT_FOUND);                        
                    break;      
            }
        });

        // $this->renderable(function (\Spatie\Permission\Exceptions\UnauthorizedException $e, $request) {
        //     return redirect('/');
        // });
    }
}
