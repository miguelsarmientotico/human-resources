<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SolicitudAtendidaExterno extends Mailable
{
    use Queueable, SerializesModels;
    public $respuesta;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($respuesta)
    {
        $this->respuesta = $respuesta;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Solicitud de Atención - SisAdmision')->view('emails.emailsolicitud');
    }
}
