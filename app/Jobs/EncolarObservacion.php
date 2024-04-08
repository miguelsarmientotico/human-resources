<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Mail\Observacion;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class EncolarObservacion implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $email;
    protected $errores;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(string $email, array $errores)
    {
        $this->email   = $email;
        $this->errores = $errores;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {
            //var_dump('se envio mail');
            Mail::send(new Observacion($this->email, $this->errores));
        } catch (\Exception $e) {
            //var_dump($e);
            Log::error($e);
        }
    }
}
