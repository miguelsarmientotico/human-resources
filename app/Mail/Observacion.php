<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class Observacion extends Mailable
{
    use Queueable, SerializesModels;

    protected $email;
    protected $errores;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(string $email, array $errores)
    {
        $this->email = $email;
        $this->errores = $errores;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->to($this->email)
                    ->subject('Observacion de datos - Recursos Humanos')
                    ->view('emails.observacion')
                    ->with([
                        'errores' => $this->errores,
                    ]);
    }
}
